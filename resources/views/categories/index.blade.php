<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Categorias</h2>

            <a href="{{ route('categories.create') }}"
               class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white">
                Nova categoria
            </a>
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
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Nome</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Tipo</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Acoes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-800">
                            <span class="mr-2 inline-block h-3 w-3 rounded-full" style="background-color: {{ $category->color ?? '#111827' }}"></span>
                            {{ $category->name }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $category->type === 'income' ? 'Entrada' : 'Saida' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($category->is_active)
                                <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Ativa</span>
                            @else
                                <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Inativa</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-sm">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Deseja remover esta categoria?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                            Nenhuma categoria cadastrada ainda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</x-app-layout>
