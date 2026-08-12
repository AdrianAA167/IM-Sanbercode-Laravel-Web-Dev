<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Home ('/')
     */
    public function index()
    {
        return view('pages.home');
    }
}
