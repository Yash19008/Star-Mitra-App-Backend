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
        if (Schema::hasTable('plans') && !Schema::hasColumn('plans', 'in_development')) {
            Schema::table('plans', function (Blueprint $table) {
                $table->boolean('in_development')->default(false)->after('is_active')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('plans') && Schema::hasColumn('plans', 'in_development')) {
            Schema::table('plans', function (Blueprint $table) {
                $table->dropIndex(['in_development']);
                $table->dropColumn('in_development');
            });
        }
    }
};

