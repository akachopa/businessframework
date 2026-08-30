<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
            $table->string('locale', 16)->default('id')->after('password');
            $table->string('timezone')->default('Asia/Jakarta')->after('locale');
            $table->string('platform_role')->default('user')->after('timezone');
            $table->timestamp('onboarding_completed_at')->nullable()->after('platform_role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'uuid',
                'locale',
                'timezone',
                'platform_role',
                'onboarding_completed_at',
            ]);
        });
    }
};
