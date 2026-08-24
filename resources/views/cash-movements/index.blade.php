<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Movimentacoes</h2>

            <div class="flex gap-3">
                <a href="{{ route('cash-movements.transfers.create') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">
                    Transferir
                </a>

                <a href="{{ route('cash-movements.create') }}"
                   class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white">
                    Nova movimentacao
                </a>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Conta</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Tipo</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Categoria</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Valor</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Data</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Descricao</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($cashMovements as $movement)
                    <tr>
                        <td class="px-4 py-3">{{ $movement->cashAccount->name }}</td>
                        <td class="px-4 py-3">{{ $movement->type }}</td>
                        <td class="px-4 py-3">{{ $movement->category->name ?? '-' }}</td>
                        <td class="px-4 py-3">R$ {{ number_format($movement->amount, 2, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $movement->movement_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $movement->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                            Nenhuma movimentacao cadastrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $cashMovements->links() }}
    </div>
</x-app-layout>
