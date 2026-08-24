@php
    $isEdit = isset($receivable);
@endphp

<div class="space-y-6">
    <div>
        <label for="client_id" class="block text-sm font-medium text-gray-700">Cliente</label>
        <select
            name="client_id"
            id="client_id"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
            required
        >
            <option value="">Selecione</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected(old('client_id', $receivable->client_id ?? '') == $client->id)>
                    {{ $client->name }}
                </option>
            @endforeach
        </select>
        @error('client_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="cash_account_id" class="block text-sm font-medium text-gray-700">Conta/Caixa</label>
        <select
            name="cash_account_id"
            id="cash_account_id"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
        >
            <option value="">Selecione</option>
            @foreach ($cashAccounts as $cashAccount)
                <option value="{{ $cashAccount->id }}" @selected(old('cash_account_id', $receivable->cash_account_id ?? '') == $cashAccount->id)>
                    {{ $cashAccount->name }}
                </option>
            @endforeach
        </select>
        @error('cash_account_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Descricao</label>
        <input
            type="text"
            name="description"
            id="description"
            value="{{ old('description', $receivable->description ?? '') }}"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
            required
        >
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="amount" class="block text-sm font-medium text-gray-700">Valor</label>
            <input
                type="number"
                step="0.01"
                min="0.01"
                name="amount"
                id="amount"
                value="{{ old('amount', isset($receivable) ? number_format((float) $receivable->amount, 2, '.', '') : '') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                required
            >
            @error('amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700">Vencimento</label>
            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date', isset($receivable) && $receivable->due_date ? $receivable->due_date->format('Y-m-d') : '') }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                required
            >
            @error('due_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if($isEdit)
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select
                name="status"
                id="status"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                required
            >
                <option value="0" @selected((int) old('status', $receivable->status->value ?? 0) === 0)>Pendente</option>
                <option value="1" @selected((int) old('status', $receivable->status->value ?? 0) === 1)>Recebido</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label for="notes" class="block text-sm font-medium text-gray-700">Observacoes</label>
        <textarea
            name="notes"
            id="notes"
            rows="4"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
        >{{ old('notes', $receivable->notes ?? '') }}</textarea>
        @error('notes')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
