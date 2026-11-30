<?php

use Illuminate\Support\Facades\Route;
use RoleRight\UserAccess\Controllers\GuestRedirectController;

// Routes omitted by menu permissions still need a destination for signed-out visitors.
Route::middleware('web')->get('/useraccess/{path?}', GuestRedirectController::class)
    ->where('path', '.*');
