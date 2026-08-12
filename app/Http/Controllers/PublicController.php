<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        // Ambil film aktif dengan paginasi (misal 10 film per halaman)
        $links = Link::where('is_active', true)->paginate(10);

        // Mengembalikan ke view public.index atau welcome
        return view('public.index', compact('links'));
    }

    public function click($id)
    {
        $link = Link::findOrFail($id);
        $link->increment('clicks');

        return redirect()->away($link->url);
    }
}