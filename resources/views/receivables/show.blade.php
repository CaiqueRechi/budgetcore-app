<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-gray-800">Detalhes da conta a receber</h2>
    </x-slot>

    <div class="max-w-3xl">
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200 space-y-4">
            <div>
                <h3 class="text-sm font-medium text-gray-500">Descricao</h3>
                <p class="mt-1 text-gray-900">{{ $receivable->description }}</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Cliente</h3>
                    <p class="mt-1 text-gray-900">{{ $receivable->client->name }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Conta/Caixa</h3>
                    <p class="mt-1 text-gray-900">{{ $receivable->cashAccount->name ?? 'Nao informado' }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Valor</h3>
                    <p class="mt-1 text-gray-900">R$ {{ number_format((float) $receivable->amount, 2, ',', '.') }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Vencimento</h3>
                    <p class="mt-1 text-gray-900">{{ $receivable->due_date->format('d/m/Y') }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Status</h3>
                    <p class="mt-1 text-gray-900">{{ $receivable->status->label() }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-medium text-gray-500">Recebido em</h3>
                    <p class="mt-1 text-gray-900">{{ $receivable->received_at?->format('d/m/Y H:i') ?? 'Ainda nao recebido' }}</p>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500">Observacoes</h3>
                <p class="mt-1 text-gray-900">{{ $receivable->notes ?: 'Sem observacoes.' }}</p>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('receivables.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Voltar
                </a>

                <a href="{{ route('receivables.edit', $receivable) }}" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                    Editar
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
