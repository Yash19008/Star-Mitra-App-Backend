<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('app_activity_logs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->bigIncrements('id');
            $table->unsignedInteger('user_id')->nullable()->index();
            $table->string('module_name', 100)->index();
            $table->string('module_navigation', 191)->nullable();
            $table->timestamp('logged_at')->index();
            $table->timestamp('created_at')->useCurrent();

            // Foreign key to users table (SET NULL on delete to preserve analytics data)
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');

            // Composite indexes for fast query performance in analytics & dashboard filtering
            $table->index(['logged_at', 'module_name'], 'idx_logged_at_module');
            $table->index(['user_id', 'logged_at'], 'idx_user_logged_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('app_activity_logs');
    }
};
