<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        $pengumumans = Pengumuman::published()->paginate(10);

        return view('pengumuman.index', compact('pengumumans'));
    }

    public function show(Pengumuman $pengumuman): View
    {
        abort_unless($pengumuman->is_published, 404);
        $pengumuman->increment('views');

        return view('pengumuman.show', compact('pengumuman'));
    }
}
