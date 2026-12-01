{{-- Biến: $category, $action, $method --}}
<form method="POST" action="{{ $action }}"
      x-data="{ name: @js(old('name', $category->name)), slug: @js(old('slug', $category->slug)), touched: {{ old('slug', $category->slug) ? 'true' : 'false' }} }"
      class="max-w-2xl space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="form-label">Tên chuyên mục <span class="text-red-600">*</span></label>
        <input id="name" name="name" type="text" x-model="name" required maxlength="255" class="form-input"
               @input="if (!touched) slug = name.normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd').replace(/Đ/g, 'D').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '')">
        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="slug" class="form-label">Đường dẫn (slug)</label>
        <input id="slug" name="slug" type="text" x-model="slug" @input="touched = slug !== ''" maxlength="255" class="form-input" placeholder="tự động tạo từ tên">
        <p class="mt-1 text-xs text-stone-500">Slug “gioi-thieu” sẽ trỏ tới trang Giới thiệu.</p>
        @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="description" class="form-label">Mô tả</label>
        <textarea id="description" name="description" rows="3" maxlength="1000" class="form-textarea">{{ old('description', $category->description) }}</textarea>
        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="sort_order" class="form-label">Thứ tự hiển thị</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order) }}" class="form-input">
            @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
            <label class="flex cursor-pointer items-center gap-3 pb-2">
                <input type="hidden" name="show_in_menu" value="0">
                <input type="checkbox" name="show_in_menu" value="1" @checked(old('show_in_menu', $category->show_in_menu)) class="h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                <span class="text-sm font-semibold">Hiện trên menu (header)</span>
            </label>
            <label class="ml-6 flex cursor-pointer items-center gap-3 pb-2">
                <input type="hidden" name="show_in_footer" value="0">
                <input type="checkbox" name="show_in_footer" value="1" @checked(old('show_in_footer', $category->show_in_footer)) class="h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                <span class="text-sm font-semibold">Hiện ở chân trang (footer)</span>
            </label>
        </div>
    </div>

    <div class="flex items-center gap-3 border-t border-stone-100 pt-5">
        <button type="submit" class="btn btn-primary">Lưu chuyên mục</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Hủy</a>
    </div>
</form>
