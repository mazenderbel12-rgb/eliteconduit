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
            $table->dateTime('EmailVerifiedAt')->nullable()->after('MotDePasse');
            $table->string('EmailOtpCode', 255)->nullable()->after('EmailVerifiedAt');
            $table->dateTime('EmailOtpExpiresAt')->nullable()->after('EmailOtpCode');
            $table->unsignedTinyInteger('EmailOtpAttempts')->default(0)->after('EmailOtpExpiresAt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table): void {
            $table->dropColumn([
                'EmailVerifiedAt',
                'EmailOtpCode',
                'EmailOtpExpiresAt',
                'EmailOtpAttempts',
            ]);
        });
    }
};
