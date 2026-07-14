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
        Schema::table('proposals', function (Blueprint $table) {
            $table->string('plan_variant')->nullable()->after('plan_year');
            $table->integer('plan_id')->unsigned()->nullable()->after('plan_variant');
            $table->string('zone')->nullable()->after('plan_id');
            $table->string('family_size')->nullable()->after('zone');
            $table->integer('highest_age')->nullable()->after('family_size');
            $table->bigInteger('sum_insured')->nullable()->after('highest_age');
            $table->decimal('premium_amount', 12, 2)->nullable()->after('sum_insured');
            $table->enum('payment_option', ['Lumpsum', 'BNPL'])->nullable()->after('premium_amount');
            $table->enum('bnpl_vendor', ['Finsall', 'BimaPay'])->nullable()->after('payment_option');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropColumn([
                'plan_variant',
                'plan_id',
                'zone',
                'family_size',
                'highest_age',
                'sum_insured',
                'premium_amount',
                'payment_option',
                'bnpl_vendor'
            ]);
        });
    }
};
