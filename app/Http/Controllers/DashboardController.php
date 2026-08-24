<?php

namespace App\Http\Controllers;

use App\Enums\PayableStatus;
use App\Enums\ReceivableStatus;
use App\Models\CashAccount;
use App\Models\CashMovement;
use App\Models\Client;
use App\Models\Payable;
use App\Models\Receivable;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $cashAccounts = CashAccount::query()
            ->where('user_id', $user->id)
            ->get();

        $pendingPayables = Payable::query()
            ->where('user_id', $user->id)
            ->where('status', PayableStatus::Pending->value);

        $pendingReceivables = Receivable::query()
            ->where('user_id', $user->id)
            ->where('status', ReceivableStatus::Pending->value);

        $monthlyMovements = CashMovement::query()
            ->where('user_id', $user->id)
            ->whereMonth('movement_date', now()->month)
            ->whereYear('movement_date', now()->year);

        $upcomingPayables = (clone $pendingPayables)
            ->with('supplier')
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $upcomingReceivables = (clone $pendingReceivables)
            ->with('client')
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $pendingReceivablesTotal = (clone $pendingReceivables)->sum('amount');
        $pendingPayablesTotal = (clone $pendingPayables)->sum('amount');

        return view('dashboard', [
            'totalBalance' => $cashAccounts->sum('balance'),
            'monthlyIncome' => (clone $monthlyMovements)
                ->where('type', CashMovement::TYPE_INCOME)
                ->sum('amount'),
            'monthlyExpenses' => (clone $monthlyMovements)
                ->where('type', CashMovement::TYPE_EXPENSE)
                ->sum('amount'),
            'pendingPayablesCount' => (clone $pendingPayables)->count(),
            'pendingReceivablesCount' => (clone $pendingReceivables)->count(),
            'pendingReceivablesTotal' => $pendingReceivablesTotal,
            'pendingPayablesTotal' => $pendingPayablesTotal,
            'projectedBalance' => $cashAccounts->sum('balance') + $pendingReceivablesTotal - $pendingPayablesTotal,
            'clientsCount' => Client::query()->where('user_id', $user->id)->count(),
            'suppliersCount' => Supplier::query()->where('user_id', $user->id)->count(),
            'accountsCount' => $cashAccounts->count(),
            'cashFlowsCount' => CashMovement::query()->where('user_id', $user->id)->count(),
            'upcomingPayables' => $upcomingPayables,
            'upcomingReceivables' => $upcomingReceivables,
        ]);
    }
}
