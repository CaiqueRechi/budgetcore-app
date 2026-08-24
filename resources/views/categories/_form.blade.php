@csrf

<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nome</label>
        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $category->name ?? '') }}"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
            required
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700">Tipo</label>
            <select
                name="type"
                id="type"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-900 focus:ring-gray-900"
                required
            >
                <option value="income" @selected(old('type', $category->type ?? '') === 'income')>Entrada</option>
                <option value="expense" @selected(old('type', $category->type ?? '') === 'expense')>Saida</option>
            </select>
            @error('type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="color" class="block text-sm font-medium text-gray-700">Cor</label>
            <input
                type="color"
                name="color"
                id="color"
                value="{{ old('color', $category->color ?? '#111827') }}"
                class="mt-1 h-10 w-full rounded-lg border-gray-300"
            >
            @error('color')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm text-gray-700">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="rounded border-gray-300"
            @checked(old('is_active', $category->is_active ?? true))
        >
        Ativa
    </label>

    <div class="flex gap-3">
        <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm text-white">
            Salvar
        </button>

        <a href="{{ route('categories.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">
            Cancelar
        </a>
    </div>
</div>
