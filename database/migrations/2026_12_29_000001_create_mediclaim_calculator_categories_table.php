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
        if (!Schema::hasTable('mediclaim_calculator_categories')) {
            Schema::create('mediclaim_calculator_categories', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->string('name', 191);
                $table->string('url', 500);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(1);
                $table->smallInteger('created_by')->nullable();
                $table->smallInteger('updated_by')->nullable();
                $table->timestamps();

                $table->unique('name', 'uq_mcc_name');
                $table->index(['is_active', 'sort_order', 'id'], 'idx_mcc_active_sort_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mediclaim_calculator_categories');
    }
};
