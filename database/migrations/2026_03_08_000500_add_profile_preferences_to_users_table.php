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
        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_share_token', 64)->nullable()->unique()->after('streak_count');
            $table->boolean('notify_email')->default(true)->after('profile_share_token');
            $table->boolean('notify_study_reminder')->default(true)->after('notify_email');
            $table->string('plan_type', 20)->default('free')->after('notify_study_reminder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'profile_share_token',
                'notify_email',
                'notify_study_reminder',
                'plan_type',
            ]);
        });
    }
};
