<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->filled('sort_order') ? $this->input('sort_order') : 0,
            'focus_y' => $this->filled('focus_y') ? $this->input('focus_y') : 72,
        ]);
    }

    public function rules(): array
    {
        $isUpdate = $this->route('slide') !== null;

        return [
            'title' => ['nullable', 'string', 'max:255'],
            'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
            'focus_y' => ['integer', 'min:0', 'max:100'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Tiêu đề',
            'image' => 'Ảnh slide',
            'link_url' => 'Liên kết',
            'sort_order' => 'Thứ tự',
            'focus_y' => 'Vị trí cắt ảnh',
        ];
    }
}
