<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FeatureBannerRequest extends FormRequest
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
        ]);
    }

    public function rules(): array
    {
        $isUpdate = $this->route('banner') !== null;

        return [
            'script_title' => ['nullable', 'string', 'max:255'],
            'main_title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'background_image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'text_position' => ['required', Rule::in(['left', 'right'])],
            'link_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'script_title' => 'Tiêu đề chữ viết tay',
            'main_title' => 'Tiêu đề chính',
            'subtitle' => 'Dòng giới thiệu',
            'description' => 'Mô tả',
            'background_image' => 'Ảnh nền',
            'text_position' => 'Vị trí chữ',
            'link_url' => 'Liên kết',
            'sort_order' => 'Thứ tự',
        ];
    }
}
