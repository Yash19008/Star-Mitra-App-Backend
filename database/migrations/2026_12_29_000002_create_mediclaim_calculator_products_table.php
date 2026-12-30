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
        if (!Schema::hasTable('mediclaim_calculator_products')) {
            Schema::create('mediclaim_calculator_products', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->unsignedInteger('category_id');
                $table->string('name', 191);
                $table->string('product_id', 100);
                $table->string('url', 500)->nullable();
                $table->boolean('is_upcoming')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(1);
                $table->smallInteger('created_by')->nullable();
                $table->smallInteger('updated_by')->nullable();
                $table->timestamps();

                $table->foreign('category_id', 'fk_mcp_category_id')
                    ->references('id')
                    ->on('mediclaim_calculator_categories')
                    ->onDelete('restrict');

                $table->unique('product_id', 'uq_mcp_product_id');
                $table->index('name', 'idx_mcp_name');
                $table->index(['category_id', 'is_active', 'is_upcoming', 'sort_order'], 'idx_mcp_cat_active_upcoming_sort');
                $table->index(['is_active', 'is_upcoming', 'sort_order'], 'idx_mcp_active_upcoming_sort');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mediclaim_calculator_products');
    }
};
