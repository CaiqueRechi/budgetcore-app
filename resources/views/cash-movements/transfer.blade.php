<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Transferencia entre contas</h2>
    </x-slot>

    <div class="rounded-xl bg-white p-6 shadow-sm border border-gray-200">
        <form action="{{ route('cash-movements.transfers.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Conta de origem</label>
                    <select name="from_cash_account_id" class="mt-1 w-full rounded-lg border-gray-300" required>
                        <option value="">Selecione</option>
                        @foreach($cashAccounts as $account)
                            <option value="{{ $account->id }}" @selected(old('from_cash_account_id') == $account->id)>
                                {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('from_cash_account_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Conta de destino</label>
                    <select name="to_cash_account_id" class="mt-1 w-full rounded-lg border-gray-300" required>
                        <option value="">Selecione</option>
                        @foreach($cashAccounts as $account)
                            <option value="{{ $account->id }}" @selected(old('to_cash_account_id') == $account->id)>
                                {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('to_cash_account_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Valor</label>
                    <input type="number" step="0.01" min="0.01" name="amount"
                           value="{{ old('amount') }}"
                           class="mt-1 w-full rounded-lg border-gray-300" required>
                    @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Data</label>
                    <input type="date" name="movement_date"
                           value="{{ old('movement_date', now()->format('Y-m-d')) }}"
                           class="mt-1 w-full rounded-lg border-gray-300" required>
                    @error('movement_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Descricao</label>
                <input type="text" name="description"
                       value="{{ old('description', 'Transferencia entre contas') }}"
                       class="mt-1 w-full rounded-lg border-gray-300" required>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Observacoes</label>
                <textarea name="notes" rows="4"
                          class="mt-1 w-full rounded-lg border-gray-300">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm text-white">
                    Salvar
                </button>

                <a href="{{ route('cash-movements.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
