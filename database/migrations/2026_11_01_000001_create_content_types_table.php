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
        if (!Schema::hasTable('content_types')) {
            Schema::create('content_types', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id')->unsigned();
                $table->string('name', 100);
                $table->string('slug', 100)->unique();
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
     */
    public function down(): void
    {
        Schema::dropIfExists('content_types');
    }
};

