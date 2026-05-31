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
        Schema::table('utilisateurs', function (Blueprint $table): void {
            $table->string('PasswordResetChannel', 20)->nullable()->after('EmailOtpAttempts');
            $table->string('PasswordResetOtpCode', 255)->nullable()->after('PasswordResetChannel');
            $table->dateTime('PasswordResetOtpExpiresAt')->nullable()->after('PasswordResetOtpCode');
            $table->unsignedTinyInteger('PasswordResetOtpAttempts')->default(0)->after('PasswordResetOtpExpiresAt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table): void {
            $table->dropColumn([
                'PasswordResetChannel',
                'PasswordResetOtpCode',
                'PasswordResetOtpExpiresAt',
                'PasswordResetOtpAttempts',
            ]);
        });
    }
};
