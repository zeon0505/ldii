<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pengumuman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBerita = Berita::count();
        $beritaPublished = Berita::where('is_published', true)->count();
        $totalPengumuman = Pengumuman::count();
        $pengumumanPublished = Pengumuman::where('is_published', true)->count();
        $beritaTerbaru = Berita::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalBerita',
            'beritaPublished',
            'totalPengumuman',
            'pengumumanPublished',
            'beritaTerbaru'
        ));
    }
}
