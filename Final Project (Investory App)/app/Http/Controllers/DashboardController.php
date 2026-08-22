<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Home ('/') dengan sapaan personal + ringkasan singkat.
     */
    public function index()
    {
        $hasProfile = auth()->user()->profile !== null;

        $hour = now()->hour;
        if ($hour < 11) {
            $greeting = 'Selamat pagi';
            $emoji = '🌤️';
        } elseif ($hour < 15) {
            $greeting = 'Selamat siang';
            $emoji = '☀️';
        } elseif ($hour < 18) {
            $greeting = 'Selamat sore';
            $emoji = '🌇';
        } else {
            $greeting = 'Selamat malam';
            $emoji = '🌙';
        }

        $totalCategory = Category::count();
        $totalProduct = Product::count();
        $totalTransactionThisMonth = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('pages.home', compact(
            'hasProfile',
            'greeting',
            'emoji',
            'totalCategory',
            'totalProduct',
            'totalTransactionThisMonth'
        ));
    }
}
