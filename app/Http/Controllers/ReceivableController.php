<?php

namespace App\Http\Controllers;

use App\Enums\ReceivableStatus;
use App\Http\Requests\StoreReceivableRequest;
use App\Http\Requests\UpdateReceivableRequest;
use App\Models\CashMovement;
use App\Models\Receivable;
use Illuminate\Http\Request;

class ReceivableController extends Controller
{
    public function index(Request $request)
    {
        $receivables = $request->user()
            ->receivables()
            ->with(['client', 'cashAccount'])
            ->orderBy('due_date')
            ->paginate(10);

        return view('receivables.index', compact('receivables'));
    }

    public function create(Request $request)
    {
        $clients = $request->user()
            ->clients()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $cashAccounts = $request->user()
            ->cashAccounts()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('receivables.create', compact('clients', 'cashAccounts'));
    }

    public function store(StoreReceivableRequest $request)
    {
        $validated = $request->validated();

        $request->user()->receivables()->create([
            ...$validated,
            'status' => ReceivableStatus::Pending,
            'received_at' => null,
        ]);

        return redirect()
            ->route('receivables.index')
            ->with('success', 'Conta a receber criada com sucesso.');
    }

    public function show(Receivable $receivable)
    {
        $this->authorizeOwner($receivable);

        $receivable->load(['client', 'cashAccount']);

        return view('receivables.show', compact('receivable'));
    }

    public function edit(Request $request, Receivable $receivable)
    {
        $this->authorizeOwner($receivable);

        $clients = $request->user()
            ->clients()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $cashAccounts = $request->user()
            ->cashAccounts()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('receivables.edit', compact('receivable', 'clients', 'cashAccounts'));
    }

    public function update(UpdateReceivableRequest $request, Receivable $receivable)
    {
        $this->authorizeOwner($receivable);

        $validated = $request->validated();
        $status = (int) $validated['status'];

        $receivable->update([
            'client_id' => $validated['client_id'],
            'cash_account_id' => $validated['cash_account_id'] ?? null,
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null,
            'status' => $status,
            'received_at' => $status === ReceivableStatus::Received->value
                ? ($receivable->received_at ?? now())
                : null,
        ]);

        $this->syncIncomeMovement($receivable);

        return redirect()
            ->route('receivables.index')
            ->with('success', 'Conta a receber atualizada com sucesso.');
    }

    public function destroy(Receivable $receivable)
    {
        $this->authorizeOwner($receivable);
        $this->referenceMovement($receivable)->delete();

        $receivable->delete();

        return redirect()
            ->route('receivables.index')
            ->with('success', 'Conta a receber removida com sucesso.');
    }

    private function syncIncomeMovement(Receivable $receivable): void
    {
        $movement = $this->referenceMovement($receivable);

        if (! $receivable->isReceived() || $receivable->cash_account_id === null) {
            $movement->delete();

            return;
        }

        $movement->updateOrCreate(
            [
                'user_id' => $receivable->user_id,
                'reference_type' => Receivable::class,
                'reference_id' => $receivable->id,
            ],
            [
                'cash_account_id' => $receivable->cash_account_id,
                'type' => CashMovement::TYPE_INCOME,
                'amount' => $receivable->amount,
                'description' => $receivable->description,
                'movement_date' => $receivable->received_at?->toDateString() ?? now()->toDateString(),
                'notes' => $receivable->notes,
            ],
        );
    }

    private function referenceMovement(Receivable $receivable)
    {
        return CashMovement::query()
            ->where('user_id', $receivable->user_id)
            ->where('reference_type', Receivable::class)
            ->where('reference_id', $receivable->id);
    }

    private function authorizeOwner(Receivable $receivable): void
    {
        abort_if($receivable->user_id !== auth()->id(), 403);
    }
}
