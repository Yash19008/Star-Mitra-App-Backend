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
    public function up()
    {
        if (!Schema::hasColumn('marketing_posters', 'is_paid')) {
            Schema::table('marketing_posters', function (Blueprint $table) {
                $table->enum('is_paid', ['free', 'paid'])->default('free')->after('remarks')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('marketing_posters', 'is_paid')) {
            Schema::table('marketing_posters', function (Blueprint $table) {
                $table->dropIndex(['is_paid']);
                $table->dropColumn('is_paid');
            });
        }
    }
};

