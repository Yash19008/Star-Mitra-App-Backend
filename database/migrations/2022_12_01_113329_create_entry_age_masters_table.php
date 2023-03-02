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
        Schema::create('entry_age_masters', function (Blueprint $table) {
            $table->engine = "InnoDB";
            $table->increments('id')->unsigned();
            $table->integer('plan_id')->unsigned();
            $table->foreign('plan_id')->references('id')->on('plan_masters');
            $table->string('plan_name');
            $table->integer('from_age')->unsigned();
            $table->enum('from_unit', ['months', 'years'])->default('years');
            $table->integer('to_age')->unsigned();
            $table->enum('to_unit', ['months', 'years'])->default('years');
            $table->enum('is_active', ['0', '1'])->default('1');
            $table->integer('created_by')->unsigned()->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('deleted_by')->unsigned()->nullable();
            $table->softDeletes()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('entry_age_masters');
    }
};
