<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $slug = filled($this->input('slug')) ? $this->input('slug') : $this->input('name');

        $this->merge([
            'slug' => Str::slug((string) $slug),
            'show_in_menu' => $this->boolean('show_in_menu'),
            'show_in_footer' => $this->boolean('show_in_footer'),
            'sort_order' => $this->filled('sort_order') ? $this->input('sort_order') : 0,
        ]);
    }

    public function rules(): array
    {
        /** @var Category|null $category */
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'show_in_menu' => ['boolean'],
            'show_in_footer' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Tên chuyên mục',
            'slug' => 'Đường dẫn (slug)',
            'description' => 'Mô tả',
            'sort_order' => 'Thứ tự',
        ];
    }
}
