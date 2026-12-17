<?php

namespace App\Http\Controllers;

use App\Models\PpidLayanan;
use App\Models\PpidPage;
use App\Models\PpidRegulasi;

class PpidController extends Controller
{
    public function profil()
    {
        $page = PpidPage::findBySlug('profil') ?? abort(404);

        return view('ppid-profil', compact('page'));
    }

    public function visiMisi()
    {
        $page = PpidPage::findBySlug('visi-misi') ?? abort(404);

        return view('ppid-visi-misi', compact('page'));
    }

    public function regulasi()
    {
        $regulasis = PpidRegulasi::orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get();

        return view('ppid-regulasi', compact('regulasis'));
    }

    public function layanan()
    {
        $layanans = PpidLayanan::orderBy('sort_order')->get();

        return view('ppid-layanan', compact('layanans'));
    }
}