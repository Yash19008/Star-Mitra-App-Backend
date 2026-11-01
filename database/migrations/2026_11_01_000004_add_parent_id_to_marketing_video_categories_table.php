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
        if (Schema::hasTable('marketing_video_categories') && !Schema::hasColumn('marketing_video_categories', 'parent_id')) {
            Schema::table('marketing_video_categories', function (Blueprint $table) {
                $table->integer('parent_id')->unsigned()->nullable()->after('id')->index();
                $table->foreign('parent_id')
                    ->references('id')
                    ->on('marketing_video_categories')
                    ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('marketing_video_categories') && Schema::hasColumn('marketing_video_categories', 'parent_id')) {
            Schema::table('marketing_video_categories', function (Blueprint $table) {
                $table->dropForeign(['parent_id']);
                $table->dropColumn('parent_id');
            });
        }
    }
};

