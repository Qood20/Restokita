@extends('layouts.admin')

@section('title', $isEditing ? 'Edit Menu' : 'Tambah Menu')

@section('content')
    @php
        $ingredientRows = old(
            'ingredients',
            $menuItem->exists
                ? $menuItem->ingredients->map(fn ($ingredient): array => [
                    'name' => $ingredient->name,
                    'amount' => $ingredient->amount,
                    'unit' => $ingredient->unit,
                    'cost_per_portion' => $ingredient->cost_per_portion,
                ])->all()
                : [],
        );
        $ingredientRows = array_slice($ingredientRows, 0, 4, true);
        if ($ingredientRows === []) {
            $ingredientRows = [['name' => '', 'amount' => '', 'unit' => '', 'cost_per_portion' => '']];
        }
    @endphp

    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $isEditing ? 'Edit Menu & Resep' : 'Tambah Menu' }}</h1>
            <p class="mt-1 text-sm text-[#5D5B4B]">Isi biaya untuk takaran bahan yang digunakan dalam satu porsi.</p>
        </div>
        <a href="{{ route('admin.menu-items.index') }}" class="rounded-xl border border-[#D7C18F] bg-white px-4 py-2 text-xs font-bold text-[#FF5A0A] hover:bg-[#FFF0CE]">
            Kembali
        </a>
    </div>

    <form method="POST" action="{{ $isEditing ? route('admin.menu-items.update', $menuItem) : route('admin.menu-items.store') }}" class="mt-6 space-y-6 rounded-3xl border border-[#E9D4A6] bg-white p-5 shadow-xs sm:p-7">
        @csrf
        @if($isEditing)
            @method('PUT')
        @endif

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Nama Menu</label>
                <input id="name" name="name" type="text" maxlength="120" value="{{ old('name', $menuItem->name) }}" required class="mt-1.5 w-full rounded-xl border border-[#D7C18F] px-3 py-2.5 text-sm focus:border-[#FF5A0A] focus:outline-none">
            </div>
            <div>
                <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Kategori</label>
                <select id="category" name="category" required class="mt-1.5 w-full rounded-xl border border-[#D7C18F] bg-white px-3 py-2.5 text-sm focus:border-[#FF5A0A] focus:outline-none">
                    <option value="">Pilih kategori</option>
                    @foreach(\App\Enums\MenuCategory::cases() as $category)
                        <option value="{{ $category->value }}" @selected(old('category', $menuItem->category?->value) === $category->value)>{{ $category->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="price" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Harga Jual (Rp)</label>
                <input id="price" name="price" type="number" min="1" step="1" value="{{ old('price', $menuItem->price) }}" required class="mt-1.5 w-full rounded-xl border border-[#D7C18F] px-3 py-2.5 text-sm focus:border-[#FF5A0A] focus:outline-none">
            </div>
            <div>
                <label for="image_url" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Path/URL Gambar (opsional)</label>
                <input id="image_url" name="image_url" type="text" maxlength="255" value="{{ old('image_url', $menuItem->image_url) }}" placeholder="/images/menu/nasi-goreng.svg" class="mt-1.5 w-full rounded-xl border border-[#D7C18F] px-3 py-2.5 text-sm focus:border-[#FF5A0A] focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-[#5D5B4B]">Deskripsi (opsional)</label>
                <textarea id="description" name="description" rows="3" maxlength="2000" class="mt-1.5 w-full rounded-xl border border-[#D7C18F] px-3 py-2.5 text-sm focus:border-[#FF5A0A] focus:outline-none">{{ old('description', $menuItem->description) }}</textarea>
            </div>
        </section>

        <section class="border-t border-[#F2DFAF] pt-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold">Bahan per porsi</h2>
                    <p class="text-xs text-[#5D5B4B]">Maksimal 4 bahan. Masukkan total biaya untuk takaran bahan tersebut dalam satu porsi.</p>
                </div>
                <button id="add-ingredient" type="button" class="rounded-xl border border-[#D7C18F] px-3 py-2 text-xs font-bold text-[#FF5A0A] hover:bg-[#FFF0CE]">
                    + Tambah Bahan
                </button>
            </div>

            <div id="ingredient-rows" class="mt-4 space-y-3">
                @foreach($ingredientRows as $index => $ingredient)
                    <div data-ingredient-row class="grid grid-cols-1 gap-3 rounded-2xl border border-[#F2DFAF] bg-[#FFF0CE] p-4 sm:grid-cols-2 xl:grid-cols-[1.2fr_0.8fr_0.8fr_1fr_auto] xl:items-end">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#5D5B4B]">Nama Bahan</label>
                            <input name="ingredients[{{ $index }}][name]" value="{{ $ingredient['name'] ?? '' }}" maxlength="100" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="Nasi">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#5D5B4B]">Takaran</label>
                            <input name="ingredients[{{ $index }}][amount]" type="number" min="0.001" max="9999999.999" step="0.001" value="{{ $ingredient['amount'] ?? '' }}" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="200">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#5D5B4B]">Satuan</label>
                            <input name="ingredients[{{ $index }}][unit]" value="{{ $ingredient['unit'] ?? '' }}" maxlength="20" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="gram / butir">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#5D5B4B]">Biaya Takaran per Porsi (Rp)</label>
                            <input name="ingredients[{{ $index }}][cost_per_portion]" type="number" min="0" max="2000000000" step="1" value="{{ $ingredient['cost_per_portion'] ?? '' }}" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="3000">
                        </div>
                        <button type="button" data-remove-ingredient class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                            Hapus
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3 border-t border-[#F2DFAF] pt-5">
            <a href="{{ route('admin.menu-items.index') }}" class="rounded-xl border border-[#D7C18F] px-4 py-2.5 text-sm font-semibold text-[#5D5B4B] hover:bg-[#FFF0CE]">Batal</a>
            <button type="submit" class="rounded-xl bg-[#FF5A0A] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#D94800]">
                {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Menu' }}
            </button>
        </div>
    </form>

    <template id="ingredient-row-template">
        <div data-ingredient-row class="grid grid-cols-1 gap-3 rounded-2xl border border-[#F2DFAF] bg-[#FFF0CE] p-4 sm:grid-cols-2 xl:grid-cols-[1.2fr_0.8fr_0.8fr_1fr_auto] xl:items-end">
            <div>
                <label class="block text-[11px] font-semibold text-[#5D5B4B]">Nama Bahan</label>
                <input name="ingredients[__INDEX__][name]" maxlength="100" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="Nasi">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#5D5B4B]">Takaran</label>
                <input name="ingredients[__INDEX__][amount]" type="number" min="0.001" max="9999999.999" step="0.001" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="200">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#5D5B4B]">Satuan</label>
                <input name="ingredients[__INDEX__][unit]" maxlength="20" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="gram / butir">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#5D5B4B]">Biaya Takaran per Porsi (Rp)</label>
                <input name="ingredients[__INDEX__][cost_per_portion]" type="number" min="0" max="2000000000" step="1" required class="mt-1 w-full rounded-lg border border-[#D7C18F] bg-white px-3 py-2 text-sm" placeholder="3000">
            </div>
            <button type="button" data-remove-ingredient class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                Hapus
            </button>
        </div>
    </template>
@endsection

@push('scripts')
<script>
    const ingredientRows = document.getElementById('ingredient-rows');
    const addIngredientButton = document.getElementById('add-ingredient');
    const ingredientTemplate = document.getElementById('ingredient-row-template');
    let nextIngredientIndex = Math.max(
        -1,
        ...Array.from(ingredientRows.querySelectorAll('[name^="ingredients["]'))
            .map((input) => Number(input.name.match(/^ingredients\[(\d+)\]/)?.[1] ?? -1))
    ) + 1;

    function updateIngredientControls() {
        const rows = ingredientRows.querySelectorAll('[data-ingredient-row]');
        addIngredientButton.disabled = rows.length >= 4;
        addIngredientButton.classList.toggle('opacity-50', rows.length >= 4);
        ingredientRows.querySelectorAll('[data-remove-ingredient]').forEach((button) => {
            button.disabled = rows.length <= 1;
            button.classList.toggle('opacity-50', rows.length <= 1);
        });
    }

    addIngredientButton.addEventListener('click', () => {
        if (ingredientRows.querySelectorAll('[data-ingredient-row]').length >= 4) {
            return;
        }

        const row = ingredientTemplate.content.cloneNode(true);
        row.querySelectorAll('[name]').forEach((input) => {
            input.name = input.name.replaceAll('__INDEX__', String(nextIngredientIndex));
        });
        nextIngredientIndex++;
        ingredientRows.appendChild(row);
        updateIngredientControls();
    });

    ingredientRows.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-ingredient]');
        if (button && ingredientRows.querySelectorAll('[data-ingredient-row]').length > 1) {
            button.closest('[data-ingredient-row]').remove();
            updateIngredientControls();
        }
    });

    updateIngredientControls();
</script>
@endpush
