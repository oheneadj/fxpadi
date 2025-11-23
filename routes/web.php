<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/design-system', function () {
    return view('design-system');
})->name('design-system');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'uploadAvatar'])->name('profile.avatar.upload');
    Route::delete('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::get('/profile/password', function () {
        return view('profile.password');
    })->name('profile.password');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/profile/team', [App\Http\Controllers\TeamController::class, 'index'])->name('profile.team');
    Route::post('/profile/team/invite', [App\Http\Controllers\TeamController::class, 'invite'])->name('profile.team.invite');
    Route::put('/profile/team/{member}', [App\Http\Controllers\TeamController::class, 'update'])->name('profile.team.update');
    Route::delete('/profile/team/{member}', [App\Http\Controllers\TeamController::class, 'destroy'])->name('profile.team.destroy');
    Route::put('/profile/team/invitation/{invitation}', [App\Http\Controllers\TeamController::class, 'updateInvitation'])->name('profile.team.invitation.update');
    Route::delete('/profile/team/invitation/{invitation}', [App\Http\Controllers\TeamController::class, 'destroyInvitation'])->name('profile.team.invitation.destroy');

    Route::get('/profile/billing', function () {
        return view('profile.billing');
    })->name('profile.billing');

    // Security routes
    Route::get('/profile/security', [App\Http\Controllers\SecurityController::class, 'index'])->name('profile.security');
    Route::post('/profile/security/2fa/enable', [App\Http\Controllers\SecurityController::class, 'enable2FA'])->name('profile.security.2fa.enable');
    Route::post('/profile/security/2fa/confirm', [App\Http\Controllers\SecurityController::class, 'confirm2FA'])->name('profile.security.2fa.confirm');
    Route::delete('/profile/security/2fa/disable', [App\Http\Controllers\SecurityController::class, 'disable2FA'])->name('profile.security.2fa.disable');
    Route::put('/profile/security/preferences', [App\Http\Controllers\SecurityController::class, 'updateSecurityPreferences'])->name('profile.security.preferences');
    Route::delete('/profile/security/sessions', [App\Http\Controllers\SecurityController::class, 'revokeAllSessions'])->name('profile.security.sessions.revoke');
    Route::delete('/profile/security/account', [App\Http\Controllers\SecurityController::class, 'deleteAccount'])->name('profile.security.account.delete');

    Route::get('/profile/integrations', [App\Http\Controllers\IntegrationController::class, 'index'])->name('profile.integrations');
    Route::post('/profile/integrations/{service}/toggle', [App\Http\Controllers\IntegrationController::class, 'toggle'])->name('profile.integrations.toggle');

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');

    Route::get('/payment/create', function () {
        return view('payment.create');
    })->name('payment.create');

    Route::get('/payment/show', function () {
        return view('payment.show');
    })->name('payment.show');

    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread', [App\Http\Controllers\NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
});

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', function () {
        return view('products.index');
    })->name('index');

    Route::get('/create', function () {
        return view('products.create');
    })->name('create');

    Route::get('/{id}', function () {
        return view('products.show');
    })->name('show');
});



Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', function () {
        return view('settings.index');
    })->name('index');
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])
    ->name('logout');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::get('/otp', function () {
    return view('auth.otp');
})->name('password.otp');

Route::get('/reset-password/{token}', function () {
    return view('auth.reset-password');
})->name('password.reset');
