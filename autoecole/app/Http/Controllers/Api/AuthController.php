<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ChangePasswordRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RequestEmailOtpRequest;
use App\Http\Requests\Api\RequestPasswordResetCodeRequest;
use App\Http\Requests\Api\ResetPasswordWithOtpRequest;
use App\Http\Requests\Api\VerifyEmailOtpRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $this->resolveUserByLogin($data['login']);

        if (!$user || !Hash::check($data['password'], $user->MotDePasse)) {
            return response()->json([
                'message' => 'Login ou mot de passe incorrect.',
                'hint' => 'Verifiez vos identifiants puis reessayez.',
                'errors' => [
                    'login' => 'Login ou mot de passe incorrect.',

                ],
            ], 401);
        }

        if (!$user->EmailVerifiedAt) {
            return response()->json([
                'message' => 'Email non verifie.',
                'hint' => 'Demandez un OTP puis validez votre email.',
                'action' => 'POST /api/auth/request-otp',
            ], 403);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'user' => $user->load(['role', 'candidat', 'personnel.candidats', 'personnel.vehicule']),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function requestOtp(RequestEmailOtpRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $this->resolveUserByLogin($data['login']);

        if (!$user || !Hash::check($data['password'], $user->MotDePasse)) {
            return response()->json([
                'message' => 'Login ou mot de passe incorrect.',
                'hint' => 'Verifiez vos identifiants puis reessayez.',
                'errors' => [
                    'login' => 'Identifiants invalides.',
                ],
            ], 401);
        }

        if ($user->EmailVerifiedAt) {
            return response()->json([
                'message' => 'Email deja verifie.',
                'hint' => 'Utilisez directement /api/auth/login.',
            ], 409);
        }

        $otp = $this->generateOtp();
        $user->forceFill([
            'EmailOtpCode' => Hash::make($otp),
            'EmailOtpExpiresAt' => now()->addMinutes(10),
            'EmailOtpAttempts' => 0,
        ])->save();

        $mailError = null;

        try {
            Mail::raw(
                "Votre code OTP AutoEcole est: {$otp}. Il expire dans 10 minutes.",
                static function ($message) use ($user): void {
                    $message->to($user->Email)->subject('Code OTP - Verification email');
                }
            );
        } catch (\Throwable $throwable) {
            $mailError = $throwable->getMessage();

            if (app()->environment('production')) {
                return response()->json([
                    'message' => 'Impossible d\'envoyer l\'email OTP.',
                    'hint' => 'Verifiez la configuration SMTP.',
                ], 500);
            }
        }

        $response = [
            'message' => 'OTP envoye sur votre email.',
            'expires_in_minutes' => 10,
        ];

        if (!app()->environment('production')) {
            $response['debug_otp'] = $otp;
            if ($mailError) {
                $response['warning'] = 'SMTP non configure: OTP retourne en mode debug.';
            }
        }

        return response()->json($response);
    }

    public function verifyOtp(VerifyEmailOtpRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $this->resolveUserByLogin($data['login']);

        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur introuvable.',
            ], 404);
        }

        if (!$user->EmailOtpCode || !$user->EmailOtpExpiresAt) {
            return response()->json([
                'message' => 'Aucun OTP actif.',
                'hint' => 'Demandez un nouveau code OTP.',
            ], 422);
        }

        if (now()->greaterThan($user->EmailOtpExpiresAt)) {
            return response()->json([
                'message' => 'OTP expire.',
                'hint' => 'Demandez un nouveau code OTP.',
            ], 422);
        }

        if ((int) $user->EmailOtpAttempts >= 5) {
            return response()->json([
                'message' => 'Trop de tentatives OTP.',
                'hint' => 'Redemandez un nouveau code OTP.',
            ], 429);
        }

        if (!Hash::check($data['otp'], $user->EmailOtpCode)) {
            $user->forceFill([
                'EmailOtpAttempts' => (int) $user->EmailOtpAttempts + 1,
            ])->save();

            return response()->json([
                'message' => 'Code OTP invalide.',
                'hint' => 'Verifiez le code recu par email.',
            ], 422);
        }

        $user->forceFill([
            'EmailVerifiedAt' => $user->EmailVerifiedAt ?: now(),
            'EmailOtpCode' => null,
            'EmailOtpExpiresAt' => null,
            'EmailOtpAttempts' => 0,
        ])->save();

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'message' => 'Email verifie avec succes.',
            'user' => $user->load(['role', 'candidat', 'personnel.candidats', 'personnel.vehicule']),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function requestPasswordResetCode(RequestPasswordResetCodeRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $this->resolveUserByIdentifier($data['identifier']);

        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur introuvable.',
            ], 404);
        }

        if (empty($user->Email)) {
            return response()->json([
                'message' => 'Email utilisateur introuvable.',
            ], 422);
        }

        $otp = $this->generateOtp();
        $user->forceFill([
            'PasswordResetChannel' => 'email',
            'PasswordResetOtpCode' => Hash::make($otp),
            'PasswordResetOtpExpiresAt' => now()->addMinutes(10),
            'PasswordResetOtpAttempts' => 0,
        ])->save();

        $warning = $this->sendResetOtpByEmail($user, $otp);

        $response = [
            'message' => 'Code de reinitialisation envoye.',
            'method' => 'email',
            'expires_in_minutes' => 10,
        ];

        if (!app()->environment('production')) {
            $response['debug_otp'] = $otp;
            if ($warning) {
                $response['warning'] = $warning;
            }
        }

        return response()->json($response);
    }

    public function resetPasswordWithOtp(ResetPasswordWithOtpRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $this->resolveUserByIdentifier($data['identifier']);

        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur introuvable.',
            ], 404);
        }

        if (!$user->PasswordResetOtpCode || !$user->PasswordResetOtpExpiresAt || !$user->PasswordResetChannel) {
            return response()->json([
                'message' => 'Aucun code de reinitialisation actif.',
                'hint' => 'Demandez un nouveau code.',
            ], 422);
        }

        if ($user->PasswordResetChannel !== 'email' || $data['method'] !== 'email') {
            return response()->json([
                'message' => 'Methode invalide pour ce code.',
                'hint' => 'Utilisez la methode email.',
            ], 422);
        }

        if (now()->greaterThan($user->PasswordResetOtpExpiresAt)) {
            return response()->json([
                'message' => 'Code expire.',
                'hint' => 'Demandez un nouveau code.',
            ], 422);
        }

        if ((int) $user->PasswordResetOtpAttempts >= 5) {
            return response()->json([
                'message' => 'Trop de tentatives.',
                'hint' => 'Demandez un nouveau code.',
            ], 429);
        }

        if (!Hash::check($data['otp'], $user->PasswordResetOtpCode)) {
            $user->forceFill([
                'PasswordResetOtpAttempts' => (int) $user->PasswordResetOtpAttempts + 1,
            ])->save();

            return response()->json([
                'message' => 'Code OTP invalide.',
            ], 422);
        }

        $user->forceFill([
            'MotDePasse' => $data['new_password'],
            'PasswordResetChannel' => null,
            'PasswordResetOtpCode' => null,
            'PasswordResetOtpExpiresAt' => null,
            'PasswordResetOtpAttempts' => 0,
        ])->save();

        return response()->json([
            'message' => 'Mot de passe reinitialise avec succes.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()?->load(['role', 'candidat', 'personnel.candidats', 'personnel.vehicule']));
    }

    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (!Hash::check($data['current_password'], $user->MotDePasse)) {
            return response()->json([
                'message' => 'Changement mot de passe refuse.',
                'reason' => 'Ancien mot de passe incorrect.',
                'errors' => [
                    'current_password' => 'Ancien mot de passe incorrect.',
                ],
            ], 422);
        }

        $user->forceFill([
            'MotDePasse' => $data['new_password'],
        ])->save();

        return response()->json([
            'message' => 'Mot de passe mis a jour avec succes.',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    private function resolveUserByLogin(string $login): ?User
    {
        return User::query()
            ->where('Login', $login)
            ->orWhere('Email', $login)
            ->first();
    }

    private function resolveUserByIdentifier(string $identifier): ?User
    {
        return User::query()
            ->where('Login', $identifier)
            ->orWhere('Email', $identifier)
            ->first();
    }

    private function generateOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function sendResetOtpByEmail(User $user, string $otp): ?string
    {
        try {
            Mail::raw(
                "Votre code de reinitialisation AutoEcole est: {$otp}. Il expire dans 10 minutes.",
                static function ($message) use ($user): void {
                    $message->to($user->Email)->subject('Code OTP - Reinitialisation mot de passe');
                }
            );

            return null;
        } catch (\Throwable $throwable) {
            if (app()->environment('production')) {
                throw $throwable;
            }

            return 'SMTP non configure: OTP retourne en mode debug.';
        }
    }
}
