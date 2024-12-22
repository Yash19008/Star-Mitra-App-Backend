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
        Schema::table('downloads', function (Blueprint $table) {
            $table->string('is_new', 10)->after('is_active')->default('false');
            $table->dateTime('is_new_expiry')->after('is_new')->nullable();
            $table->integer('is_new_days')->after('is_new_expiry')->nullable();
        });

        Schema::table('sales_tools', function (Blueprint $table) {
            $table->string('is_new', 10)->after('is_active')->default('false');
            $table->dateTime('is_new_expiry')->after('is_new')->nullable();
            $table->integer('is_new_days')->after('is_new_expiry')->nullable();
        });

        Schema::table('servicing_tools', function (Blueprint $table) {
            $table->string('is_new', 10)->after('is_active')->default('false');
            $table->dateTime('is_new_expiry')->after('is_new')->nullable();
            $table->integer('is_new_days')->after('is_new_expiry')->nullable();
        });

        Schema::table('marketing_posters', function (Blueprint $table) {
            $table->string('is_new', 10)->after('is_active')->default('false');
            $table->dateTime('is_new_expiry')->after('is_new')->nullable();
            $table->integer('is_new_days')->after('is_new_expiry')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dateTime('last_login')->after('is_active')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('downloads', function (Blueprint $table) {
            $table->dropColumn('is_new');
            $table->dropColumn('is_new_expiry');
            $table->dropColumn('is_new_days');
        });

        Schema::table('sales_tools', function (Blueprint $table) {
            $table->dropColumn('is_new');
            $table->dropColumn('is_new_expiry');
            $table->dropColumn('is_new_days');
        });

        Schema::table('servicing_tools', function (Blueprint $table) {
            $table->dropColumn('is_new');
            $table->dropColumn('is_new_expiry');
            $table->dropColumn('is_new_days');
        });

        Schema::table('marketing_posters', function (Blueprint $table) {
            $table->dropColumn('is_new');
            $table->dropColumn('is_new_expiry');
            $table->dropColumn('is_new_days');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('last_login');
        });
    }
};
