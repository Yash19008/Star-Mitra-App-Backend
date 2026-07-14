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
        if (!Schema::hasColumn('download_categories', 'icon')) {
            Schema::table('download_categories', function (Blueprint $table) {
                $table->string('icon')->nullable();
            });
        }
        if (!Schema::hasColumn('marketing_categories', 'icon')) {
            Schema::table('marketing_categories', function (Blueprint $table) {
                $table->string('icon')->nullable();
            });
        }
        if (!Schema::hasColumn('sales_tool_categories', 'icon')) {
            Schema::table('sales_tool_categories', function (Blueprint $table) {
                $table->string('icon')->nullable();
            });
        }
        if (!Schema::hasColumn('servicing_tool_categories', 'icon')) {
            Schema::table('servicing_tool_categories', function (Blueprint $table) {
                $table->string('icon')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('download_categories', 'icon')) {
            Schema::table('download_categories', function (Blueprint $table) {
                $table->dropColumn('icon');
            });
        }
        if (Schema::hasColumn('marketing_categories', 'icon')) {
            Schema::table('marketing_categories', function (Blueprint $table) {
                $table->dropColumn('icon');
            });
        }
        if (Schema::hasColumn('sales_tool_categories', 'icon')) {
            Schema::table('sales_tool_categories', function (Blueprint $table) {
                $table->dropColumn('icon');
            });
        }
        if (Schema::hasColumn('servicing_tool_categories', 'icon')) {
            Schema::table('servicing_tool_categories', function (Blueprint $table) {
                $table->dropColumn('icon');
            });
        }
    }
};
