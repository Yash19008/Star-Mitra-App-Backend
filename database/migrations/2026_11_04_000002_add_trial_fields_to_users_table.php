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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'trial_activated_at')) {
                $table->dateTime('trial_activated_at')->nullable()->after('app_version');
            }
            if (!Schema::hasColumn('users', 'trial_expires_at')) {
                $table->dateTime('trial_expires_at')->nullable()->after('trial_activated_at')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'trial_expires_at')) {
                $table->dropIndex(['trial_expires_at']);
                $table->dropColumn('trial_expires_at');
            }
            if (Schema::hasColumn('users', 'trial_activated_at')) {
                $table->dropColumn('trial_activated_at');
            }
        });
    }
};

