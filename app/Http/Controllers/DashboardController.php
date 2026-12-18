<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index(Request $request)
    {
        return view('dashboard', [
            'title' => 'Dashboard',
            'subtitle' => 'Ringkasan operasional toko',
            'breadcrumb' => null,
        ]);
    }
}
