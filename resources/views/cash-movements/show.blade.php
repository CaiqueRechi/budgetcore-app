<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Detalhes da movimentacao</h2>
    </x-slot>

    <div class="max-w-3xl">
        <div class="rounded-xl bg-white p-6 shadow-sm border border-gray-200 space-y-4">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Conta</h3>
                    <p class="mt-1 text-gray-900">{{ $cashMovement->cashAccount->name }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Tipo</h3>
                    <p class="mt-1 text-gray-900">{{ $cashMovement->type }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Categoria</h3>
                    <p class="mt-1 text-gray-900">{{ $cashMovement->category->name ?? 'Sem categoria' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Valor</h3>
                    <p class="mt-1 text-gray-900">R$ {{ number_format((float) $cashMovement->amount, 2, ',', '.') }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Data</h3>
                    <p class="mt-1 text-gray-900">{{ $cashMovement->movement_date->format('d/m/Y') }}</p>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500">Descricao</h3>
                <p class="mt-1 text-gray-900">{{ $cashMovement->description }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500">Observacoes</h3>
                <p class="mt-1 text-gray-900">{{ $cashMovement->notes ?: 'Sem observacoes.' }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('cash-movements.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
                    Voltar
                </a>
                <a href="{{ route('cash-movements.edit', $cashMovement) }}" class="rounded-lg bg-gray-900 px-4 py-2 text-sm text-white">
                    Editar
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
