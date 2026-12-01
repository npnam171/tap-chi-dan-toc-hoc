{{-- Biến: $slide, $action, $method --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      x-data="imagePreview(@js($slide->image ? $slide->image_url : null), {{ (int) old('focus_y', $slide->focus_y ?? 72) }})"
      class="max-w-2xl space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="title" class="form-label">Tiêu đề (dùng làm mô tả ảnh)</label>
        <input id="title" name="title" type="text" value="{{ old('title', $slide->title) }}" maxlength="255" class="form-input">
        @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="image" class="form-label">Ảnh slide @if (! $slide->exists)<span class="text-red-600">*</span>@endif</label>
        <div class="mb-3 overflow-hidden rounded-lg bg-stone-100" x-show="src" x-cloak>
            <img :src="src" alt="Xem trước đúng khung hiển thị trang chủ" class="aspect-[1920/658] w-full object-cover" :style="`object-position: 50% ${focus}%`">
        </div>
        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" @change="pick($event)"
               class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold hover:file:bg-stone-200">
        @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div x-show="src" x-cloak>
        <label for="focus_y" class="form-label">Vị trí cắt ảnh trên trang chủ</label>
        <input id="focus_y" name="focus_y" type="range" min="0" max="100" step="1" x-model.number="focus" class="w-full accent-[#72151b]">
        <div class="flex justify-between text-xs text-stone-500">
            <span>Giữ phần trên ảnh (đầu người, bầu trời)</span>
            <span>Giữ phần dưới ảnh</span>
        </div>
        <p class="mt-1 text-xs text-stone-500">Kéo thanh trượt cho đến khi khung xem trước ở trên hiện đủ khuôn mặt. Ảnh ngang dài (khoảng 3:1) không cần chỉnh.</p>
        @error('focus_y')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="link_url" class="form-label">Liên kết khi bấm vào ảnh (tùy chọn)</label>
        <input id="link_url" name="link_url" type="text" value="{{ old('link_url', $slide->link_url) }}" maxlength="255" class="form-input" placeholder="/bai-viet/ten-bai-viet">
        @error('link_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="sort_order" class="form-label">Thứ tự hiển thị</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $slide->sort_order) }}" class="form-input">
            @error('sort_order')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
            <label class="flex cursor-pointer items-center gap-3 pb-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active)) class="h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                <span class="text-sm font-semibold">Đang hiển thị</span>
            </label>
        </div>
    </div>

    <div class="flex items-center gap-3 border-t border-stone-100 pt-5">
        <button type="submit" class="btn btn-primary">Lưu slide</button>
        <a href="{{ route('admin.slides.index') }}" class="btn btn-light">Hủy</a>
    </div>
</form>
