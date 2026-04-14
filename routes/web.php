<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/lacak', [App\Http\Controllers\HomeController::class, 'track'])->name('ticket.track');

Route::get('/syarat', function () {
    return view('syarat');
});

Route::get('/faq', [App\Http\Controllers\FaqController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/tickets/create', [App\Http\Controllers\TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [App\Http\Controllers\TicketController::class, 'store'])->name('tickets.store');

    // Custom Helpdesk Dashboard (Admin & Staff)
    Route::get('/helpdesk', [App\Http\Controllers\CustomHelpdeskController::class, 'index'])->name('helpdesk.dashboard');
    Route::get('/helpdesk/overview', [App\Http\Controllers\CustomHelpdeskController::class, 'overview'])->name('helpdesk.overview');
    Route::get('/helpdesk/tickets/{id}', [App\Http\Controllers\CustomHelpdeskController::class, 'show'])->name('helpdesk.show');
    Route::post('/helpdesk/tickets/{id}/reply', [App\Http\Controllers\CustomHelpdeskController::class, 'reply'])->name('helpdesk.reply');
    Route::post('/helpdesk/tickets/{id}/close', [App\Http\Controllers\CustomHelpdeskController::class, 'close'])->name('helpdesk.close');
    Route::post('/helpdesk/tickets/{id}/takeover', [App\Http\Controllers\CustomHelpdeskController::class, 'takeover'])->name('helpdesk.takeover');

    // Pelapor Dashboard (External User)
    Route::get('/dashboard', [App\Http\Controllers\PelaporController::class, 'index'])->name('pelapor.dashboard');
    Route::get('/dashboard/tickets/{id}', [App\Http\Controllers\PelaporController::class, 'show'])->name('pelapor.show');
    Route::post('/dashboard/tickets/{id}/reply', [App\Http\Controllers\PelaporController::class, 'reply'])->name('pelapor.reply');

    // Admin – Manajemen Pengumuman
    Route::prefix('admin/announcements')->name('admin.announcements.')->group(function () {
        Route::get('/',                                   [App\Http\Controllers\AnnouncementController::class, 'index'])  ->name('index');
        Route::get('/create',                             [App\Http\Controllers\AnnouncementController::class, 'create']) ->name('create');
        Route::post('/',                                  [App\Http\Controllers\AnnouncementController::class, 'store'])  ->name('store');
        Route::get('/{announcement}/edit',                [App\Http\Controllers\AnnouncementController::class, 'edit'])   ->name('edit');
        Route::put('/{announcement}',                     [App\Http\Controllers\AnnouncementController::class, 'update']) ->name('update');
        Route::delete('/{announcement}',                  [App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('destroy');
        Route::patch('/{announcement}/toggle',            [App\Http\Controllers\AnnouncementController::class, 'toggle']) ->name('toggle');
    });

    // Admin – Manajemen User (super-admin & admin only)
    Route::prefix('admin/users')->name('admin.users.')->group(function () {
        Route::get('/',              [App\Http\Controllers\UserManagementController::class, 'index'])        ->name('index');
        Route::get('/create',        [App\Http\Controllers\UserManagementController::class, 'create'])       ->name('create');
        Route::post('/',             [App\Http\Controllers\UserManagementController::class, 'store'])        ->name('store');
        Route::get('/{user}/edit',   [App\Http\Controllers\UserManagementController::class, 'edit'])         ->name('edit');
        Route::put('/{user}',        [App\Http\Controllers\UserManagementController::class, 'update'])       ->name('update');
        Route::delete('/{user}',     [App\Http\Controllers\UserManagementController::class, 'destroy'])      ->name('destroy');
        Route::patch('/{user}/toggle',[App\Http\Controllers\UserManagementController::class, 'toggleActive'])->name('toggle');
    });

    // Admin – Monitoring Petugas (super-admin & admin only)
    Route::prefix('admin/monitoring')->name('admin.monitoring.')->group(function () {
        Route::get('/',         [App\Http\Controllers\StaffMonitoringController::class, 'index'])->name('index');
        Route::get('/{id}',     [App\Http\Controllers\StaffMonitoringController::class, 'show']) ->name('show');
    });
});


// ─── External Auth (Pelapor) ────────────────────────────────────────────────
Route::get('/login/external', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return redirect()->route(in_array($role, ['admin', 'staff']) ? 'helpdesk.dashboard' : 'pelapor.dashboard');
    }
    return view('auth.login-external');
})->name('login.external');

Route::post('/login/external', [App\Http\Controllers\Auth\ExternalAuthController::class, 'login'])->name('login.external.submit');
Route::post('/register/external', [App\Http\Controllers\Auth\ExternalAuthController::class, 'register'])->name('register.external.submit');

// ─── Internal Auth (Admin & Petugas) ────────────────────────────────────────
Route::get('/login/internal', [App\Http\Controllers\Auth\InternalAuthController::class, 'showLogin'])->name('login.internal');
Route::post('/login/internal', [App\Http\Controllers\Auth\InternalAuthController::class, 'login'])->name('login.internal.submit');

// ─── Shared Logout (role-aware) ─────────────────────────────────────────────
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    $type = auth()->user()?->type ?? 'external';    // 'internal' | 'external'

    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Arahkan ke halaman login yang sesuai
    return redirect()->route($type === 'internal' ? 'login.internal' : 'login.external')
        ->with('success', 'Anda berhasil keluar dari sistem.');
})->name('logout');


// ─── Social Auth ─────────────────────────────────────────────────────────────
Route::get('/auth/google', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback']);

// ─── Default /login → pilihan login ─────────────────────────────────────────
Route::get('/login', function () {
    return redirect()->route('login.internal');
})->name('login');

