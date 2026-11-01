<?php

namespace App\Services;

use Google_Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\UserDevice;
use App\Models\PushNotification;
use GuzzleHttp\Client;
use Exception;

class FirebaseService
{
    /**
     * Get OAuth2 access token for FCM HTTP v1 API.
     * Caches the token since it's valid for 1 hour.
     */
    public function getAccessToken(): ?string
    {
        try {
            return Cache::remember('fcm_access_token', 3300, function () { // 55 mins
                $credentialsRel = config('services.firebase.credentials') ?? env('FIREBASE_CREDENTIALS', 'storage/app/firebase-service-account.json');
                $credentialsPath = base_path($credentialsRel);
                if (!file_exists($credentialsPath)) {
                    throw new Exception("Firebase credentials file not found at {$credentialsPath}");
                }

                $client = new Google_Client();
                $client->setAuthConfig($credentialsPath);
                $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

                $token = $client->fetchAccessTokenWithAssertion();

                if (isset($token['access_token'])) {
                    return $token['access_token'];
                }

                throw new Exception('Could not fetch valid access token.');
            });
        } catch (Exception $e) {
            Log::error('FirebaseService getAccessToken Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Build standard FCM HTTP v1 message structure (DRY helper).
     */
    protected function buildMessagePayload(string $targetKey, string $targetValue, string $title, string $body, ?string $imageUrl = null, ?string $link = null): array
    {
        $dataPayload = [
            'title'   => (string) $title,
            'body'    => (string) $body,
            'message' => (string) $body,
        ];

        if ($link) {
            $dataPayload['link'] = (string) $link;
        }

        $message = [
            'message' => [
                $targetKey => $targetValue,
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                ],
                'data' => $dataPayload,
                'android' => [
                    'priority' => 'high',
                    'notification' => [
                        'channel_id'    => 'high_importance_channel',
                        'icon'          => 'ic_stat_name',
                        'sound'         => 'notification_sound',
                        'default_sound' => true,
                    ],
                ],
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => 'default',
                        ],
                    ],
                ],
            ],
        ];

        if ($imageUrl) {
            // FCM v1 standard image field
            $message['message']['notification']['image'] = $imageUrl;

            // Android notification image
            $message['message']['android']['notification']['image'] = $imageUrl;

            // iOS rich notification configuration
            $message['message']['apns']['payload']['aps']['mutable-content'] = 1;
            $message['message']['apns']['fcm_options'] = [
                'image' => $imageUrl,
            ];

            // Data payload keys for mobile app listeners (Flutter, React Native, custom native receivers)
            $message['message']['data']['image'] = (string) $imageUrl;
            $message['message']['data']['image_url'] = (string) $imageUrl;
            $message['message']['data']['imageUrl'] = (string) $imageUrl;
            $message['message']['data']['picture'] = (string) $imageUrl;
        }

        return $message;
    }

    /**
     * Send notification to a specific token.
     */
    public function sendToToken(string $token, string $title, string $body, ?string $imageUrl = null, ?string $link = null): bool
    {
        $projectId = config('services.firebase.project_id') ?? env('FIREBASE_PROJECT_ID');
        if (!$projectId) {
            Log::error('FIREBASE_PROJECT_ID is not configured in services.firebase.project_id or .env');
            return false;
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return false;
        }

        $client = new Client(['timeout' => 10]);
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $message = $this->buildMessagePayload('token', $token, $title, $body, $imageUrl, $link);

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => "Bearer {$accessToken}",
                    'Content-Type' => 'application/json',
                ],
                'json' => $message,
            ]);

            return $response->getStatusCode() === 200;
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $responseBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : $e->getMessage();
            Log::error("FCM Send RequestException for token {$token}: " . $responseBody);

            // Auto-clean dead or unregistered tokens immediately
            if ($e->hasResponse() && in_array($e->getResponse()->getStatusCode(), [400, 404])) {
                if (str_contains($responseBody, 'UNREGISTERED') || str_contains($responseBody, 'NOT_FOUND')) {
                    UserDevice::where('fcm_token', $token)->delete();
                    User::where('firebase_id', $token)->update(['firebase_id' => null]);
                    Log::info("Cleaned up unregistered FCM token: {$token}");
                }
            }

            return false;
        } catch (Exception $e) {
            Log::error("FCM Send Error for token {$token}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification to a topic (e.g. 'all_users').
     * Highly scalable: 1 single request from Laravel delivers to 30,000+ users via Google FCM fan-out.
     */
    public function sendToTopic(string $topic, string $title, string $body, ?string $imageUrl = null, ?string $link = null): array
    {
        $projectId = config('services.firebase.project_id') ?? env('FIREBASE_PROJECT_ID');
        if (!$projectId) {
            Log::error('FIREBASE_PROJECT_ID is not configured in services.firebase.project_id or .env');
            return ['success' => false, 'error' => 'FIREBASE_PROJECT_ID is not configured'];
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Could not obtain FCM access token.'];
        }

        // Clean topic name (remove any leading /topics/)
        $cleanTopic = preg_replace('~^/topics/~', '', trim($topic));

        $client = new Client(['timeout' => 15]);
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $message = $this->buildMessagePayload('topic', $cleanTopic, $title, $body, $imageUrl, $link);

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => "Bearer {$accessToken}",
                    'Content-Type' => 'application/json',
                ],
                'json' => $message,
            ]);

            $bodyContents = (string) $response->getBody();
            $data = json_decode($bodyContents, true);

            return [
                'success' => $response->getStatusCode() === 200,
                'message_id' => $data['name'] ?? null,
                'error' => null,
            ];
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $responseBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : $e->getMessage();
            Log::error("FCM Topic Send RequestException for topic {$cleanTopic}: " . $responseBody);
            return ['success' => false, 'error' => $responseBody];
        } catch (Exception $e) {
            Log::error("FCM Topic Send Error for topic {$cleanTopic}: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Subscribe a batch of device tokens to a topic (max 1,000 tokens per call).
     */
    public function subscribeTokensToTopic(array $tokens, string $topic): array
    {
        $cleanTopic = preg_replace('~^/topics/~', '', trim($topic));
        $tokens = array_values(array_filter(array_unique($tokens)));

        if (empty($tokens)) {
            return ['success' => true, 'subscribed_count' => 0];
        }

        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Could not obtain FCM access token.'];
        }

        $client = new Client(['timeout' => 30]);
        $url = 'https://iid.googleapis.com/iid/v1:batchAdd';

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization'      => "Bearer {$accessToken}",
                    'access_token_auth' => 'true',
                    'Content-Type'       => 'application/json',
                ],
                'json' => [
                    'to'                  => "/topics/{$cleanTopic}",
                    'registration_tokens' => $tokens,
                ],
            ]);

            $data = json_decode((string) $response->getBody(), true);
            $results = $data['results'] ?? [];
            $successCount = 0;
            foreach ($results as $res) {
                if (empty($res['error'])) {
                    $successCount++;
                }
            }

            return [
                'success'          => true,
                'subscribed_count' => $successCount,
                'results'          => $results,
            ];
        } catch (Exception $e) {
            Log::error("FCM Topic Subscription Error for topic {$cleanTopic}: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Send notification to all registered user device tokens.
     */
    public function sendToAllUsers(PushNotification $notification): array
    {
        $sent = 0;
        $failed = 0;
        $errors = [];

        $hasDevices = UserDevice::count() > 0;
        $tokenColumn = $hasDevices ? 'fcm_token' : 'firebase_id';
        $query = $hasDevices
            ? UserDevice::whereNotNull('fcm_token')->where('fcm_token', '!=', '')
            : User::whereNotNull('firebase_id')->where('firebase_id', '!=', '');

        $query->chunk(500, function ($records) use ($notification, $tokenColumn, &$sent, &$failed, &$errors) {
            foreach ($records as $record) {
                $token = $record->$tokenColumn;
                $success = $this->sendToToken(
                    $token,
                    $notification->title,
                    $notification->body,
                    $notification->image_url,
                    $notification->link
                );

                if ($success) {
                    $sent++;
                } else {
                    $failed++;
                    if (count($errors) < 10) {
                        $id = $record->id ?? 'unknown';
                        $errors[] = "Failed for token ID: {$id}";
                    }
                }
            }
        });

        return [
            'sent' => $sent,
            'failed' => $failed,
            'errors' => $errors
        ];
    }
}
