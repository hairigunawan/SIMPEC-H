<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

class AdminRegionController extends Controller
{
    public function index(): View
    {
        $farmers = User::query()
            ->where('role', User::ROLE_FARMER)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'nama_lengkap', 'desa', 'is_active', 'latitude', 'longitude']);

        $villageSummary = User::query()
            ->where('role', User::ROLE_FARMER)
            ->selectRaw('desa, COUNT(*) AS farmer_count, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_count')
            ->groupBy('desa')
            ->orderBy('desa')
            ->get();

        return view('admin.regions.index', [
            'mapPoints' => $farmers->map(fn (User $farmer): array => [
                'name' => $farmer->nama_lengkap,
                'village' => $farmer->desa,
                'active' => $farmer->is_active,
                'latitude' => (float) $farmer->latitude,
                'longitude' => (float) $farmer->longitude,
            ])->values(),
            'villageSummary' => $villageSummary,
            'mappedFarmerCount' => $farmers->count(),
        ]);
    }
}
