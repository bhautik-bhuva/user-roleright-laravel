<?php

use Illuminate\Support\Facades\Route;
use RoleRight\UserAccess\Controllers\SsoController;

// Authentication must be reachable before the user has any local menu rights.
Route::middleware('web')->get('/sso/callback', SsoController::class)->name('useraccess.sso.callback');
