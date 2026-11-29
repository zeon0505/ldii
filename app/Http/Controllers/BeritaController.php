<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(): View
    {
        $beritas = Berita::published()->paginate(10);

        return view('berita.index', compact('beritas'));
    }

    public function show(string $slug): View
    {
        $berita = Berita::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $berita->increment('views');
        $beritaTerkait = Berita::published()->where('id', '!=', $berita->id)->limit(3)->get();

        return view('berita.show', compact('berita', 'beritaTerkait'));
    }
}
