<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('popup_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('popup_id');
            $table->unsignedInteger('user_id'); // Match star_mitra users.id, which is int(10) unsigned
            $table->timestamp('viewed_at')->useCurrent();
            
            $table->foreign('popup_id')->references('id')->on('popups')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Prevent multiple entries for same user & popup
            $table->unique(['popup_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('popup_user');
    }
};
