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
        if (Schema::hasTable('other_calculators')) {
            Schema::table('other_calculators', function (Blueprint $table) {
                if (!Schema::hasColumn('other_calculators', 'icon')) {
                    $table->string('icon', 255)->nullable()->after('other_calculator_category_id');
                }
                if (Schema::hasColumn('other_calculators', 'content_type_id')) {
                    $table->dropForeign(['content_type_id']);
                    $table->dropColumn('content_type_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('other_calculators')) {
            Schema::table('other_calculators', function (Blueprint $table) {
                if (Schema::hasColumn('other_calculators', 'icon')) {
                    $table->dropColumn('icon');
                }
                if (!Schema::hasColumn('other_calculators', 'content_type_id')) {
                    $table->integer('content_type_id')->unsigned()->nullable()->after('other_calculator_category_id')->index();
                    $table->foreign('content_type_id')
                        ->references('id')
                        ->on('content_types')
                        ->onDelete('set null');
                }
            });
        }
    }
};

