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
        Schema::table('push_notifications', function (Blueprint $table) {
            $table->boolean('is_recurring')->default(false)->after('frequency');
            $table->string('recurring_day')->nullable()->after('is_recurring'); // e.g. 1-7 for weekly, 1-31 for monthly
            $table->time('recurring_time')->nullable()->after('recurring_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('push_notifications', function (Blueprint $table) {
            $table->dropColumn(['is_recurring', 'recurring_day', 'recurring_time']);
        });
    }
};
