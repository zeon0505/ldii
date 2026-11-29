<?php

namespace App\Http\Controllers;

use App\Models\Pengurus;
use Illuminate\View\View;

class OrganisasiController extends Controller
{
    public function tentang(): View
    {
        return view('organisasi.tentang');
    }

    public function susunanPengurus(): View
    {
        $pengurusList = Pengurus::ordered()->get();

        return view('organisasi.susunan-pengurus', compact('pengurusList'));
    }

    public function delapanPokokPikiran(): View
    {
        return view('organisasi.delapan-pokok-pikiran');
    }

    public function contact(): View
    {
        return view('organisasi.contact');
    }
}
