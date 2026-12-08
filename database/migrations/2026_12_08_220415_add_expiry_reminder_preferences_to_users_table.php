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
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('expiry_reminders_enabled')->default(true)->after('role');
            $table->unsignedTinyInteger('expiry_reminder_days')->default(3)->after('expiry_reminders_enabled');
            $table->timestamp('last_expiry_reminded_at')->nullable()->after('expiry_reminder_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'expiry_reminders_enabled',
                'expiry_reminder_days',
                'last_expiry_reminded_at',
            ]);
        });
    }
};
