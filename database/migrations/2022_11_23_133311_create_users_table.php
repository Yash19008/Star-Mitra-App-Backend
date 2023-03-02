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
        Schema::create('users', function (Blueprint $table) {
            $table->engine = "InnoDB";
            $table->increments('id')->unsigned();
            $table->string('full_name',255)->nullable();
            $table->integer('otp')->nullable();
            $table->string('email',255)->nullable();
            $table->string('password',255)->nullable();
            $table->string('mobile',255)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('session')->nullable();
            $table->enum('gender', ['male', 'female','other'])->default('other')->nullable();
            $table->enum('is_active', ['0', '1'])->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
