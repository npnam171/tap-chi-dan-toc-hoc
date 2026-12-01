{{-- Biến: $banner, $action, $method --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      x-data="imagePreview(@js($banner->background_image ? $banner->background_url : null))"
      class="max-w-3xl space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="main_title" class="form-label">Chữ chính (serif vàng) <span class="text-red-600">*</span></label>
            <input id="main_title" name="main_title" type="text" value="{{ old('main_title', $banner->main_title) }}" required maxlength="255" class="form-input" placeholder="VĂN HÓA">
            @error('main_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="script_title" class="form-label">Chữ viết tay (script vàng)</label>
            <input id="script_title" name="script_title" type="text" value="{{ old('script_title', $banner->script_title) }}" maxlength="255" class="form-input" placeholder="Người Ê Đê">
            @error('script_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="subtitle" class="form-label">Dòng giới thiệu (chữ trắng lớn)</label>
        <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $banner->subtitle) }}" maxlength="500" class="form-input">
        @error('subtitle')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="description" class="form-label">Mô tả (đoạn trích nghiêng nhỏ)</label>
        <textarea id="description" name="description" rows="4" maxlength="2000" class="form-textarea">{{ old('description', $banner->description) }}</textarea>
        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="background_image" class="form-label">Ảnh nền @if (! $banner->exists)<span class="text-red-600">*</span>@endif</label>
        <div class="mb-3 overflow-hidden rounded-lg bg-stone-100" x-show="src" x-cloak>
            <img :src="src" alt="Xem trước" class="aspect-[2.4/1] w-full object-cover">
        </div>
        <input id="background_image" type="file" name="background_image" accept="image/jpeg,image/png,image/webp" @change="pick($event)"
               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold hover:file:bg-stone-200">
        <p class="mt-1 text-xs text-stone-500">Khuyến nghị ảnh ngang, tối thiểu 1920×800px. Vùng đặt chữ nên để tối/ít chi tiết.</p>
        @error('background_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-3">
        <div>
            <label for="text_position" class="form-label">Vị trí chữ</label>
            <select id="text_position" name="text_position" class="form-select">
                <option value="left" @selected(old('text_position', $banner->text_position) === 'left')>Căn trái</option>
                <option value="right" @selected(old('text_position', $banner->text_position) === 'right')>Căn phải</option>
            </select>
            @error('text_position')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="form-label">Thứ tự</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $banner->sort_order) }}" class="form-input">
            @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
            <label class="flex cursor-pointer items-center gap-3 pb-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active)) class="h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                <span class="text-sm font-semibold">Đang hiển thị</span>
            </label>
        </div>
    </div>

    <div>
        <label for="link_url" class="form-label">Liên kết “Xem thêm” (tùy chọn)</label>
        <input id="link_url" name="link_url" type="text" value="{{ old('link_url', $banner->link_url) }}" maxlength="255" class="form-input" placeholder="/chuyen-muc/van-hoa">
        @error('link_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center gap-3 border-t border-stone-100 pt-5">
        <button type="submit" class="btn btn-primary">Lưu banner</button>
        <a href="{{ route('admin.feature-banners.index') }}" class="btn btn-light">Hủy</a>
    </div>
</form>
