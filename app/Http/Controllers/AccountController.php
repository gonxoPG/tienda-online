<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Show the authenticated user's account area.
     */
    public function show(Request $request): View
    {
        return view('account.show', [
            'user' => $request->user(),
        ]);
    }
}
