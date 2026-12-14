<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    // The admin dashboard (only admins get here, thanks to the "admin" middleware)
    public function index()
    {
        return view('admin.dashboard');
    }
}
