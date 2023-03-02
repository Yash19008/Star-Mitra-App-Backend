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
        Schema::create('premium_imports', function (Blueprint $table) {
            $table->engine = "InnoDB";
            $table->increments('id')->unsigned();
            $table->integer('plan_id')->unsigned();
            $table->foreign('plan_id')->references('id')->on('plan_masters');
            $table->string('plan_name');
            $table->integer('parameter_id')->unsigned();
            $table->foreign('parameter_id')->references('id')->on('parameter_masters');
            $table->string('parameter_name');
            $table->integer('sum_assured_id')->unsigned();
            $table->foreign('sum_assured_id')->references('id')->on('sum_assured_masters');
            $table->string('sum_assured_amount');
            $table->string('parameter_value');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('premium_imports');
    }
};
