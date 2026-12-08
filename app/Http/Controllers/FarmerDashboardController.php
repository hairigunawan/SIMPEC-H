<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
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
        ]);
    }
}
