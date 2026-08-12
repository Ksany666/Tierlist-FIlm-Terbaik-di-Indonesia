<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLinks = Link::count();
        $activeLinks = Link::where('is_active', true)->count();
        $totalClicks = Link::sum('clicks');
        
        // Ambil 1 film dengan klik terbanyak
        $mostPopularLink = Link::orderBy('clicks', 'desc')->first();
        
        // Ambil top 5 film terbanyak klik untuk grafik
        $topLinks = Link::orderBy('clicks', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalLinks', 
            'activeLinks', 
            'totalClicks', 
            'mostPopularLink', 
            'topLinks'
        ));
    }
}