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
        Schema::create('sum_assured_masters', function (Blueprint $table) {
            $table->engine = "InnoDB";
            $table->increments('id')->unsigned();
            $table->string('sum_assured',255);
            $table->string('slug', 255);
            $table->text('description');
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
        Schema::dropIfExists('sum_assured_masters');
    }
};
