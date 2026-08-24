<?php

namespace App\Http\Controllers;

use App\Models\CashMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CashMovementController extends Controller
{
    public function index(Request $request)
    {
        $cashMovements = $request->user()
            ->cashMovements()
            ->with(['cashAccount', 'category'])
            ->latest('movement_date')
            ->paginate(15);

        return view('cash-movements.index', compact('cashMovements'));
    }

    public function create(Request $request)
    {
        $cashAccounts = $this->activeCashAccounts($request);
        $categories = $this->activeCategories($request);
        $types = CashMovement::types();

        return view('cash-movements.create', compact('cashAccounts', 'categories', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->movementRules($request));

        $request->user()->cashMovements()->create([
            'cash_account_id' => $validated['cash_account_id'],
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'movement_date' => $validated['movement_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('cash-movements.index')
            ->with('success', 'Movimentacao registrada com sucesso.');
    }

    public function show(CashMovement $cashMovement)
    {
        $this->authorizeOwner($cashMovement);

        return view('cash-movements.show', compact('cashMovement'));
    }

    public function edit(Request $request, CashMovement $cashMovement)
    {
        $this->authorizeOwner($cashMovement);

        $cashAccounts = $this->activeCashAccounts($request);
        $categories = $this->activeCategories($request);
        $types = CashMovement::types();

        return view('cash-movements.edit', compact('cashMovement', 'cashAccounts', 'categories', 'types'));
    }

    public function update(Request $request, CashMovement $cashMovement)
    {
        $this->authorizeOwner($cashMovement);

        $validated = $request->validate($this->movementRules($request));

        $cashMovement->update($validated);

        return redirect()
            ->route('cash-movements.index')
            ->with('success', 'Movimentacao atualizada com sucesso.');
    }

    public function destroy(CashMovement $cashMovement)
    {
        $this->authorizeOwner($cashMovement);

        $cashMovement->delete();

        return redirect()
            ->route('cash-movements.index')
            ->with('success', 'Movimentacao removida com sucesso.');
    }

    public function createTransfer(Request $request)
    {
        $cashAccounts = $this->activeCashAccounts($request);

        return view('cash-movements.transfer', compact('cashAccounts'));
    }

    public function storeTransfer(Request $request)
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'from_cash_account_id' => [
                'required',
                'integer',
                'different:to_cash_account_id',
                Rule::exists('cash_accounts', 'id')->where('user_id', $userId),
            ],
            'to_cash_account_id' => [
                'required',
                'integer',
                Rule::exists('cash_accounts', 'id')->where('user_id', $userId),
            ],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'movement_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $out = $request->user()->cashMovements()->create([
                'cash_account_id' => $validated['from_cash_account_id'],
                'type' => CashMovement::TYPE_TRANSFER_OUT,
                'amount' => $validated['amount'],
                'description' => $validated['description'],
                'movement_date' => $validated['movement_date'],
                'reference_type' => 'cash_transfer',
                'notes' => $validated['notes'] ?? null,
            ]);

            $in = $request->user()->cashMovements()->create([
                'cash_account_id' => $validated['to_cash_account_id'],
                'type' => CashMovement::TYPE_TRANSFER_IN,
                'amount' => $validated['amount'],
                'description' => $validated['description'],
                'movement_date' => $validated['movement_date'],
                'reference_type' => 'cash_transfer',
                'reference_id' => $out->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            $out->update(['reference_id' => $in->id]);
        });

        return redirect()
            ->route('cash-movements.index')
            ->with('success', 'Transferencia registrada com sucesso.');
    }

    private function movementRules(Request $request): array
    {
        $userId = $request->user()->id;

        return [
            'cash_account_id' => [
                'required',
                'integer',
                Rule::exists('cash_accounts', 'id')->where('user_id', $userId),
            ],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'type' => ['required', 'in:' . implode(',', CashMovement::types())],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:255'],
            'movement_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    private function activeCashAccounts(Request $request)
    {
        return $request->user()
            ->cashAccounts()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    private function activeCategories(Request $request)
    {
        return $request->user()
            ->categories()
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
    }

    private function authorizeOwner(CashMovement $cashMovement): void
    {
        abort_if($cashMovement->user_id !== auth()->id(), 403);
    }
}
