<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengumuman;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $beritas = Berita::published()->limit(5)->get();
        $pengumumans = Pengumuman::published()->limit(3)->get();

        return view('home', compact('beritas', 'pengumumans'));
    }
}
