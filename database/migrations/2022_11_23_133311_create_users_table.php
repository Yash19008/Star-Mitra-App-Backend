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
            $table->string('email_id',255)->nullable();
            $table->string('password',255)->nullable();
            $table->bigInteger('mobile_number',255)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->integer('user_level')->nullable();
            $table->text('bio')->nullable();
            $table->text('achievements')->nullable();
            $table->string('photo',255)->nullable();
            $table->string('company_logo',255)->nullable();
            $table->string('company_name',255)->nullable();
            $table->text('session')->nullable();
            $table->enum('gender', ['male', 'female','other'])->default('other')->nullable();
            $table->enum('is_active', ['yes', 'no'])->default('yes');
            $table->smallInteger('created_by')->nullable();
            $table->smallInteger('updated_by')->nullable();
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
