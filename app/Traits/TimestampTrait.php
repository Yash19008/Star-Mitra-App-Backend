<?php

namespace App\Traits;

use JWTAuth;

trait TimestampTrait
{

    public static function bootTimestampTrait()
    {
        static::creating(function ($item) {
            try {
                $user = JWTAuth::parseToken()->toUser();
                $item->inserted_by_id = $user->id;
                $item->updated_by_id = $user->id;
            } catch (\Exception $e) {
            }
        });
     
        static::updating(function ($item) {
            try {
                $user = JWTAuth::parseToken()->toUser();
                $item->updated_by_id = $user->id;
            } catch (\Exception $e) {
            }
        });

        static::deleting(function ($item) {
            $user = JWTAuth::parseToken()->toUser();
            $item->deleted_by = $user->id;
        });
    }

}