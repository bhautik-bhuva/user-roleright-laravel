<?php

namespace RoleRight\UserAccess\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GuestRedirectController
{
    public function __invoke(Request $request): RedirectResponse
    {
        abort_if($request->user() !== null, 404);

        return redirect('/', $request->isMethodSafe() ? 302 : 303);
    }
}
