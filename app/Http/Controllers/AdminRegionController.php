<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Contracts\View\View;

class AdminRegionController extends Controller
{
    public function index(): View
    {
        $lands = Lahan::with('petani:id,nama_lengkap')
            ->whereNull('diarsipkan_pada')
            ->whereHas('petani', fn ($query) => $query->where('peran', User::ROLE_FARMER))
            ->orderBy('nama_lahan')->orderBy('id')
            ->get(['id', 'petani_id', 'nama_lahan', 'desa', 'alamat_patokan', 'luas_hektar', 'lintang', 'bujur']);

        $villages = collect(config('farmer.villages'))->merge($lands->pluck('desa'))->unique();
        $groups = $lands->groupBy('desa');
        $base = Machine::query()->first(['lintang_pangkalan', 'bujur_pangkalan']);

        return view('admin.regions.index', compact('lands', 'villages', 'groups', 'base'));
    }
}
