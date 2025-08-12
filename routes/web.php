<?php
    use App\Http\Controllers\Auth_controller;
    use App\Http\Controllers\Dashboard_controller;

    Route::get('/account', [Dashboard_controller::class, 'account'])->name('account');

    // Login routes
    Route::get('/login', [Auth_controller::class, 'showLoginForm'])->name('login');
    Route::post('/login', [Auth_controller::class, 'login'])->name('login.submit');

    // Register routes
    Route::get('/register', [Auth_controller::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [Auth_controller::class, 'register'])->name('register.submit');

    // Dashboard route
    Route::get('/dashboard', [Dashboard_controller::class, 'index'])->name('dashboard');

    // Logout
    Route::post('/logout', [Auth_controller::class, 'logout'])->name('logout');
?>