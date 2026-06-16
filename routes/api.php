<?php

use App\Domains\IdentityAccess\Http\Controllers\AuthController;
use App\Domains\IdentityAccess\Http\Controllers\PermissionController;
use App\Domains\IdentityAccess\Http\Controllers\RoleController;
use App\Domains\IdentityAccess\Http\Controllers\UserController;
use App\Domains\Organizations\Http\Controllers\OrganizationController;
use App\Domains\Organizations\Http\Controllers\OrganizationMemberController;
use App\Domains\Organizations\Http\Controllers\OrganizationSettingsController;
use App\Domains\Organizations\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', function () {
        return response()->json([
            'data' => [
                'status' => 'ok',
                'service' => config('eltiam.name'),
            ],
        ]);
    })->name('api.v1.health');

    Route::post('auth/login', [AuthController::class, 'login'])->name('api.v1.auth.login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');
        Route::get('auth/me', [AuthController::class, 'me'])->name('api.v1.auth.me');

        Route::apiResource('users', UserController::class);
        Route::apiResource('roles', RoleController::class);
        Route::get('permissions', [PermissionController::class, 'index'])->name('api.v1.permissions.index');
        Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('api.v1.permissions.show');

        Route::apiResource('organizations', OrganizationController::class);

        Route::get('organizations/{organization}/members', [OrganizationMemberController::class, 'index'])
            ->name('api.v1.organizations.members.index');
        Route::post('organizations/{organization}/members', [OrganizationMemberController::class, 'store'])
            ->name('api.v1.organizations.members.store');
        Route::delete('organizations/{organization}/members/{user}', [OrganizationMemberController::class, 'destroy'])
            ->name('api.v1.organizations.members.destroy');

        Route::get('organizations/{organization}/settings', [OrganizationSettingsController::class, 'show'])
            ->name('api.v1.organizations.settings.show');
        Route::put('organizations/{organization}/settings', [OrganizationSettingsController::class, 'update'])
            ->name('api.v1.organizations.settings.update');

        Route::get('organizations/{organization}/subscription', [SubscriptionController::class, 'show'])
            ->name('api.v1.organizations.subscription.show');
        Route::put('organizations/{organization}/subscription', [SubscriptionController::class, 'update'])
            ->name('api.v1.organizations.subscription.update');
    });
});
