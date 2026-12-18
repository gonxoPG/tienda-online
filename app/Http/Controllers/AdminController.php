<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Show the test administration panel protected by the admin middleware.
     */
    public function index(Request $request): View
    {
        return view('admin.index', [
            'user' => $request->user(),
        ]);
    }
}
