<?php

namespace App\Http\Requests;

use App\Enums\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAdminMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $menuItem = $this->route('menuItem');
        $menuItemId = $menuItem instanceof MenuItem ? $menuItem->id : null;
        $categories = array_map(fn (MenuCategory $category): string => $category->value, MenuCategory::cases());
        $uniqueName = Rule::unique('menu_items', 'name');

        if ($menuItemId !== null) {
            $uniqueName->ignore($menuItemId);
        }

        return [
            'name' => ['required', 'string', 'max:120', $uniqueName],
            'category' => ['required', Rule::in($categories)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1', 'max:2000000000'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'ingredients' => ['required', 'array', 'min:1', 'max:4'],
            'ingredients.*.name' => ['required', 'string', 'max:100'],
            'ingredients.*.amount' => ['required', 'numeric', 'gt:0', 'max:9999999.999'],
            'ingredients.*.unit' => ['required', 'string', 'max:20'],
            'ingredients.*.cost_per_portion' => ['required', 'integer', 'min:0', 'max:2000000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ingredients.required' => 'Tambahkan minimal satu bahan untuk menu.',
            'ingredients.min' => 'Tambahkan minimal satu bahan untuk menu.',
            'ingredients.max' => 'Setiap menu maksimal memiliki 4 bahan.',
            'ingredients.*.name.required' => 'Nama bahan wajib diisi.',
            'ingredients.*.amount.required' => 'Takaran bahan per porsi wajib diisi.',
            'ingredients.*.amount.gt' => 'Takaran bahan harus lebih dari 0.',
            'ingredients.*.unit.required' => 'Satuan bahan wajib diisi.',
            'ingredients.*.cost_per_portion.required' => 'Biaya bahan untuk takaran per porsi wajib diisi.',
        ];
    }
}
