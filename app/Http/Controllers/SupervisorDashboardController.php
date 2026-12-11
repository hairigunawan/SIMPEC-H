<?php

namespace App\Http\Controllers;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\MachineExpense;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SupervisorDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        return view('supervisor.dashboard', [
            'pendingRequests' => HarvestRequest::query()->where('status', HarvestRequest::STATUS_PENDING)->count(),
            'scheduledHarvests' => HarvestRequest::query()->where('status', HarvestRequest::STATUS_SCHEDULED)->where('supervisor_id', $supervisor->id)->count(),
            'pendingPayments' => Rental::query()->where('supervisor_id', $supervisor->id)->where('payment_status', Rental::PAYMENT_UNPAID)->count(),
            'paidPayments' => Rental::query()->where('supervisor_id', $supervisor->id)->where('payment_status', Rental::PAYMENT_PAID)->count(),
            'machineAvailable' => Machine::query()->where('status', Machine::STATUS_AVAILABLE)->count(),
            'machineMaintenance' => Machine::query()->where('status', Machine::STATUS_MAINTENANCE)->count(),
            'recentExpenses' => MachineExpense::query()->with('machine')->latest('expense_date')->latest('id')->limit(5)->get(),
            'recentRentals' => Rental::query()->with(['farmer', 'machine'])->where('supervisor_id', $supervisor->id)->latest('harvest_date')->latest('id')->limit(5)->get(),
        ]);
    }
}
