<?php

use App\Http\Controllers\Api\AdminSetupController;
use App\Http\Controllers\Api\AccountCreationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CandidatController;
use App\Http\Controllers\Api\CandidatProfileController;
use App\Http\Controllers\Api\CircuitController;
use App\Http\Controllers\Api\ExamenController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\PersonnelController;
use App\Http\Controllers\Api\QcmTestController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\ReponseCandidatController;
use App\Http\Controllers\Api\ReponseController;
use App\Http\Controllers\Api\ResultatController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SeanceController;
use App\Http\Controllers\Api\UtilisateurController;
use App\Http\Controllers\Api\VehiculeController;
use App\Http\Controllers\Api\MoniteurDashboardController;
use App\Http\Controllers\Api\FcmController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/request-otp', [AuthController::class, 'requestOtp']);
Route::post('auth/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('auth/forgot-password/request-code', [AuthController::class, 'requestPasswordResetCode']);
Route::post('auth/forgot-password/reset', [AuthController::class, 'resetPasswordWithOtp']);
Route::post('auth/setup-admin', AdminSetupController::class);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/change-password', [AuthController::class, 'changePassword']);
    Route::post('fcm/token', [FcmController::class, 'updateToken']);

    Route::middleware('role:administrateur')->group(function (): void {
        Route::post('accounts/candidat', [AccountCreationController::class, 'createCandidat']);
        Route::post('accounts/moniteur', [AccountCreationController::class, 'createMoniteur']);
        Route::post('accounts/personnel-code', [AccountCreationController::class, 'createPersonnelCode']);

        Route::apiResource('roles', RoleController::class);
        Route::apiResource('personnels', PersonnelController::class);
        Route::apiResource('vehicules', VehiculeController::class);
        Route::apiResource('circuits', CircuitController::class);
        Route::get('admin/examens-planning', [MoniteurDashboardController::class, 'examensPlanningAdmin']);
    });

    Route::apiResource('utilisateurs', UtilisateurController::class);

    Route::middleware('role:moniteur')->group(function (): void {
        Route::get('moniteur/dashboard', [MoniteurDashboardController::class, 'show']);
        Route::get('moniteur/examens-planning', [MoniteurDashboardController::class, 'examensPlanning']);
    });

    Route::middleware('role:personnel code,personnel_code')->group(function (): void {
        Route::get('personnel-code/dashboard', [MoniteurDashboardController::class, 'showPersonnelCode']);
        Route::get('personnel-code/examens-planning', [MoniteurDashboardController::class, 'examensPlanningPersonnelCode']);
    });

    Route::get('admin/dashboard', [\App\Http\Controllers\Api\AdminDashboardController::class, 'index']);

    // Common resources for all authenticated roles - controllers handle internal role-based filtering
    Route::apiResource('candidats', CandidatController::class);
    Route::post('seances/sync-status', [SeanceController::class, 'syncStatuses']);
    Route::patch('seances/{id}/confirm', [SeanceController::class, 'confirm']);
    Route::patch('seances/{id}/refuse', [SeanceController::class, 'refuse']);
    Route::apiResource('seances', SeanceController::class);
    Route::apiResource('examens', ExamenController::class);
    Route::get('payment-config', [PaiementController::class, 'getConfig']);
    Route::post('payment-config', [PaiementController::class, 'updateConfig']);
    Route::get('paiements/summary/{candidatId?}', [PaiementController::class, 'getBillingSummary']);
    Route::apiResource('paiements', PaiementController::class);
    Route::apiResource('qcm-tests', QcmTestController::class);
    Route::apiResource('questions', QuestionController::class);
    Route::apiResource('reponses', ReponseController::class);
    Route::apiResource('resultats', ResultatController::class);
    Route::apiResource('reponses-candidat', ReponseCandidatController::class);

    Route::middleware('role:administrateur,personnel code,moniteur,candidat')->group(function (): void {
        // Any future role-specific cross-role resources can go here
    });

    Route::middleware('role:candidat')->group(function (): void {
        Route::get('candidat/profile', [CandidatProfileController::class, 'show']);
        Route::get('candidat/progression', [CandidatProfileController::class, 'progression']);
        Route::put('candidat/profile', [CandidatProfileController::class, 'update']);
        Route::put('candidat/profile/password', [CandidatProfileController::class, 'changePassword']);
    });

    Route::middleware('role:administrateur,personnel code,moniteur,candidat')->group(function (): void {
        Route::get('messages/conversations', [MessageController::class, 'conversations']);
        Route::get('messages/contacts', [MessageController::class, 'contacts']);
        Route::get('messages/conversations/{otherUserId}', [MessageController::class, 'conversation']);
        Route::post('messages/{id}/delete-for-me', [MessageController::class, 'deleteForMe']);
        Route::apiResource('messages', MessageController::class);
        Route::put('notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
        Route::apiResource('notifications', NotificationController::class);
    });
});
