<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_devices', function (Blueprint $table) {
            $table->id();
            // Match starmitra users.id, which is int(10) unsigned
            $table->unsignedInteger('user_id');
            $table->string('fcm_token', 255)->unique();
            $table->string('platform', 50)->nullable()->comment('android, ios, web');
            $table->string('device_name', 150)->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'last_seen_at']);
        });

        // Migrate existing tokens from users table without failing on duplicate tokens
        try {
            DB::statement("
                INSERT IGNORE INTO user_devices (user_id, fcm_token, last_seen_at, created_at, updated_at)
                SELECT id, firebase_id, NOW(), NOW(), NOW()
                FROM users
                WHERE firebase_id IS NOT NULL AND firebase_id != ''
            ");
        } catch (\Throwable $e) {
            // Ignore if running in isolated or empty database test environment
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_devices');
    }
};
