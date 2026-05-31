<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    public function generateAndSend(User $user): void
    {
        $otp = (string) random_int(100000, 999999);

        $user->update([
            'email_verification_code' => $otp,
            'email_verification_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        Mail::raw(
            "Votre code OTP Auto-Ecole: {$otp}\nValable 10 minutes.",
            static function ($message) use ($user): void {
                $message->to($user->Email)
                    ->subject('Verification email - OTP');
            }
        );
    }
}

