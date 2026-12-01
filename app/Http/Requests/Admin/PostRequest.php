<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Dùng chung cho tạo mới và cập nhật bài viết. */
class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => filled($this->input('slug')) ? Str::slug((string) $this->input('slug')) : null,
            'is_featured_home' => $this->boolean('is_featured_home'),
            'is_sidebar_highlight' => $this->boolean('is_sidebar_highlight'),
        ]);
    }

    public function rules(): array
    {
        /** @var Post|null $post */
        $post = $this->route('post');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'layout' => ['sometimes', 'in:plain,hero,banner'],
            'designer_name' => ['nullable', 'string', 'max:255'],
            'source_name' => ['nullable', 'string', 'max:255'],
            'hero_script_title' => ['nullable', 'string', 'max:120'],
            'hero_main_title' => ['nullable', 'string', 'max:120'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'is_featured_home' => ['boolean'],
            'is_sidebar_highlight' => ['boolean'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'Chuyên mục',
            'title' => 'Tiêu đề',
            'slug' => 'Đường dẫn (slug)',
            'layout' => 'Bố cục bài viết',
            'designer_name' => 'Người thiết kế',
            'source_name' => 'Nguồn (Theo …)',
            'hero_script_title' => 'Tiêu đề chữ viết tay',
            'hero_main_title' => 'Tiêu đề chính trên banner',
            'excerpt' => 'Mô tả ngắn',
            'content' => 'Nội dung',
            'author_name' => 'Bút danh',
            'status' => 'Trạng thái',
            'published_at' => 'Ngày xuất bản',
            'thumbnail' => 'Ảnh đại diện',
            'banner_image' => 'Ảnh banner',
        ];
    }
}
