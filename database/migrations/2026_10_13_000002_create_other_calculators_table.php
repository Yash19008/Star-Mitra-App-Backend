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
        Schema::create('other_calculators', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('other_calculator_category_id')->unsigned();
            $table->foreign('other_calculator_category_id')
                ->references('id')
                ->on('other_calculator_categories')
                ->onDelete('cascade');
            $table->string('link', 500);
            $table->text('remarks')->nullable();
            $table->enum('is_active', ['yes', 'no'])->default('yes');
            $table->string('is_new', 10)->default('false');
            $table->dateTime('is_new_expiry')->nullable();
            $table->integer('is_new_days')->nullable();
            $table->smallInteger('created_by')->nullable();
            $table->smallInteger('deleted_by')->nullable();
            $table->smallInteger('updated_by')->nullable();
            $table->softDeletes()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('other_calculators');
    }
};
