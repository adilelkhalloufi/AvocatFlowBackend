<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\LegalCaseController;
use App\Http\Controllers\Api\CaseTypeController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\NotificationController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

// Protected routes
Route::group(['middleware' => ['auth:sanctum']], function (): void {
    // Auth routes
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);

    // Dashboard routes
    Route::get('reports/dashboard', [DashboardController::class, 'index']);
    Route::get('reports/cases-by-status', [DashboardController::class, 'casesByStatus']);
    Route::get('reports/cases-by-type', [DashboardController::class, 'casesByType']);
    Route::get('reports/monthly-statistics', [DashboardController::class, 'monthlyStatistics']);

    // Case management
    Route::apiResource('cases', LegalCaseController::class, ['names' => 'api.cases']);
    Route::get('cases/{legalCase}/documents', [LegalCaseController::class, 'documents'])->name('api.cases.documents');
    Route::get('cases/{legalCase}/notes', [LegalCaseController::class, 'notes'])->name('api.cases.notes');
    Route::post('cases/{legalCase}/notes', [LegalCaseController::class, 'addNote'])->name('api.cases.notes.store');

    // Document management
    Route::post('cases/{legalCase}/documents', [DocumentController::class, 'store'])->name('api.documents.store');
    Route::get('documents/{document}', [DocumentController::class, 'show'])->name('api.documents.show');
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('api.documents.download');
    Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('api.documents.destroy');

    // Client management
    Route::apiResource('clients', ClientController::class, ['names' => 'api.clients']);
    Route::get('clients/{client}/cases', [ClientController::class, 'cases'])->name('api.clients.cases');

    // Case types
    Route::apiResource('case-types', CaseTypeController::class, ['names' => 'api.case-types']);

    // Notifications and alerts
    Route::get('notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
    Route::post('notifications/{alert}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('api.notifications.read-all');
    Route::get('alerts', [NotificationController::class, 'alerts'])->name('api.alerts');
    Route::get('deadlines', [NotificationController::class, 'deadlines'])->name('api.deadlines');
});

// Development/Debug route
Route::get('config', function () {
    // Test if app in debug mode
    if (env('APP_DEBUG') == true) {
        Artisan::call('migrate:fresh --seed');
        return response()->json([
            'message' => 'Database refreshed and seeded successfully',
            'timestamp' => now(),
        ]);
    }

    return response()->json([
        'message' => 'This endpoint is only available in debug mode',
    ], 403);
});