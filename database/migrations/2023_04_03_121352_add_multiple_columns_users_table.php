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
        Schema::table('users', function (Blueprint $table) {
            $table->text('short_description')->after('gender')->nullable();
            $table->string('facebook')->after('short_description')->nullable();
            $table->string('whatsapp')->after('facebook')->nullable();
            $table->string('twitter')->after('whatsapp')->nullable();
            $table->string('linkedin')->after('twitter')->nullable();
            $table->string('instagram')->after('linkedin')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
