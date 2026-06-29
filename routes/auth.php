<?php

declare(strict_types=1);

Route::inertia('login', 'Auth/LoginPage')->name('auth.login');
Route::inertia('register', 'Auth/RegisterPage')->name('auth.register');
