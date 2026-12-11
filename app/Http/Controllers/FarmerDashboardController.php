<?php

namespace App\Http\Controllers;

use App\Models\HarvestRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FarmerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $farmer = $request->user();

        abort_unless($farmer instanceof User && $farmer->role === 'petani' && $farmer->is_active, 403);

        $rentals = $farmer->farmerRentals()
            ->latest('harvest_date')
            ->latest('id')
            ->get();

        return view('dashboard.farmer', [
            'farmer' => $farmer,
            'rentals' => $rentals,
            'harvestRequests' => HarvestRequest::query()
                ->where('farmer_id', $farmer->id)
                ->latest('preferred_date')
                ->latest('id')
                ->get(),
        ]);
    }

    public function storeHarvestRequest(Request $request): RedirectResponse
    {
        $farmer = $request->user();
        abort_unless($farmer instanceof User && $farmer->role === User::ROLE_FARMER && $farmer->is_active, 403);

        $validated = $request->validate([
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'estimated_kg' => ['nullable', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000000'],
            'estimated_bag_count' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! $farmer->desa) {
            return back()->withErrors(['notes' => 'Data desa akun petani belum lengkap.']);
        }

        HarvestRequest::query()->create([
            ...$validated,
            'farmer_id' => $farmer->id,
            'village' => $farmer->desa,
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        return back()->with('status', 'Pengajuan panen berhasil dikirim.');
    }
}
