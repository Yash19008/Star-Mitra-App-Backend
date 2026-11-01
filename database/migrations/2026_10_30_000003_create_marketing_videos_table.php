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
        if (!Schema::hasTable('marketing_videos')) {
            Schema::create('marketing_videos', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->integer('marketing_video_category_id')->unsigned();
                $table->foreign('marketing_video_category_id')->references('id')->on('marketing_video_categories')->onDelete('cascade');
                $table->string('poster', 255)->nullable();
                $table->string('video_type', 20)->nullable();
                $table->string('youtube_link', 500)->nullable();
                $table->string('vimeo_link', 500)->nullable();
                $table->text('remarks')->nullable();
                $table->enum('is_paid', ['free', 'paid'])->default('free')->index();
                $table->string('is_new', 10)->default('false');
                $table->dateTime('is_new_expiry')->nullable();
                $table->integer('is_new_days')->nullable();
                $table->enum('is_active', ['yes', 'no'])->default('yes')->index();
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
        Schema::dropIfExists('marketing_videos');
    }
};

