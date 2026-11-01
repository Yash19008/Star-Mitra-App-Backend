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
        if (!Schema::hasTable('marketing_video_categories')) {
            Schema::create('marketing_video_categories', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->string('category_name', 255)->nullable();
                $table->string('thumbnail_image', 255)->nullable();
                $table->string('icon', 255)->nullable();
                $table->enum('is_active', ['yes', 'no'])->default('yes');
                $table->smallInteger('created_by')->nullable();
                $table->smallInteger('updated_by')->nullable();
                $table->softDeletes()->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('marketing_video_categories');
    }
};

