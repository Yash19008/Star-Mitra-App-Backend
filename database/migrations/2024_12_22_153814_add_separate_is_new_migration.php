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
        Schema::table('marketing_posters', function (Blueprint $table) {
            $table->string('is_new', 10)->after('is_active')->default('false');
            $table->dateTime('is_new_expiry')->after('is_new')->nullable();
            $table->integer('is_new_days')->after('is_new_expiry')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('marketing_posters', function (Blueprint $table) {
            $table->dropColumn('is_new');
            $table->dropColumn('is_new_expiry');
            $table->dropColumn('is_new_days');
        });
    }
};
