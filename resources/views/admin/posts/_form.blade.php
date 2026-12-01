{{-- Biến: $post, $categories, $action, $method --}}
<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      x-data="postForm({
          title: @js(old('title', $post->title)),
          slug: @js(old('slug', $post->slug)),
          thumbnail: @js($post->thumbnail ? $post->thumbnail_url : null),
          banner: @js($post->banner_image ? $post->banner_url : null),
      })"
      class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    {{-- CỘT TRÁI: nội dung --}}
    <div class="space-y-5 lg:col-span-2">
        <section class="space-y-5 rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <div>
                <label for="title" class="form-label">Tiêu đề <span class="text-red-600">*</span></label>
                <input id="title" name="title" type="text" x-model="title" @input="onTitle()" required maxlength="255" class="form-input !text-base !font-semibold">
                @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="slug" class="form-label">Đường dẫn (slug)</label>
                <div class="flex items-center gap-2">
                    <span class="hidden text-sm text-stone-400 sm:inline">/bai-viet/</span>
                    <input id="slug" name="slug" type="text" x-model="slug" @input="onSlug()" maxlength="255" class="form-input" placeholder="tự động tạo từ tiêu đề">
                </div>
                @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="excerpt" class="form-label">Mô tả ngắn</label>
                <textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" class="form-textarea">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <label class="form-label">Nội dung bài viết</label>
            <p class="mb-2 text-xs text-stone-500">Bấm biểu tượng ảnh trên thanh công cụ để tải ảnh lên và chèn trực tiếp vào bài.</p>
            <input type="hidden" name="content" id="content-input" value="{{ old('content', $post->content) }}">
            <div data-quill data-input="#content-input" data-upload="{{ route('admin.posts.upload-image') }}"></div>
            @error('content')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-1 text-sm font-bold text-stone-900">Bố cục &amp; tiêu đề đầu bài</h2>
            <p class="mb-4 text-xs text-stone-500">“Hero lớn”: ảnh toàn khung, chữ nghệ thuật giữa trang (ví dụ “Nghệ thuật” + “CỒNG CHIÊNG”). “Banner”: dải ảnh phía trên, tiêu đề lớn bên dưới. “Thường”: tiêu đề chữ lớn, không ảnh bìa.</p>
            <div class="mb-4">
                <label for="layout" class="form-label">Bố cục bài viết</label>
                <select id="layout" name="layout" class="form-input">
                    @foreach (['plain' => 'Thường (tiêu đề chữ lớn)', 'hero' => 'Hero lớn (ảnh toàn khung + chữ nghệ thuật)', 'banner' => 'Banner (dải ảnh + tiêu đề lớn)'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('layout', $post->layout ?: 'plain') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('layout')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="hero_script_title" class="form-label">Chữ viết tay</label>
                    <input id="hero_script_title" name="hero_script_title" type="text" value="{{ old('hero_script_title', $post->hero_script_title) }}" maxlength="120" class="form-input" placeholder="Nghệ thuật">
                    @error('hero_script_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="hero_main_title" class="form-label">Chữ chính (in hoa)</label>
                    <input id="hero_main_title" name="hero_main_title" type="text" value="{{ old('hero_main_title', $post->hero_main_title) }}" maxlength="120" class="form-input" placeholder="CỒNG CHIÊNG">
                    @error('hero_main_title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="author_name" class="form-label">Bút danh (hiển thị cuối bài)</label>
                <input id="author_name" name="author_name" type="text" value="{{ old('author_name', $post->author_name) }}" maxlength="120" class="form-input" placeholder="Trí Dũng">
                @error('author_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mt-4">
                <label for="source_name" class="form-label">Nguồn cuối bài (hiển thị “Theo …”)</label>
                <input id="source_name" name="source_name" type="text" value="{{ old('source_name', $post->source_name) }}" maxlength="255" class="form-input" placeholder="Minh Hồng">
                @error('source_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="mt-4">
                <label for="designer_name" class="form-label">Người thiết kế (bố cục “Hero lớn”)</label>
                <input id="designer_name" name="designer_name" type="text" value="{{ old('designer_name', $post->designer_name) }}" maxlength="255" class="form-input" placeholder="Minh Phan">
                @error('designer_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>
    </div>

    {{-- CỘT PHẢI: xuất bản + ảnh --}}
    <div class="space-y-5">
        <section class="space-y-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="text-sm font-bold text-stone-900">Xuất bản</h2>

            <div>
                <label for="status" class="form-label">Trạng thái</label>
                <select id="status" name="status" class="form-select">
                    <option value="draft" @selected(old('status', $post->status) === 'draft')>Bản nháp</option>
                    <option value="published" @selected(old('status', $post->status) === 'published')>Đã xuất bản</option>
                </select>
                @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="published_at" class="form-label">Ngày xuất bản</label>
                <input id="published_at" name="published_at" type="datetime-local"
                       value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="form-input">
                <p class="mt-1 text-xs text-stone-500">Để trống sẽ lấy thời điểm xuất bản hiện tại.</p>
                @error('published_at')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="category_id" class="form-label">Chuyên mục <span class="text-red-600">*</span></label>
                <select id="category_id" name="category_id" required class="form-select">
                    <option value="">— Chọn chuyên mục —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="space-y-3 border-t border-stone-100 pt-4">
                <label class="flex cursor-pointer items-start gap-3">
                    <input type="hidden" name="is_featured_home" value="0">
                    <input type="checkbox" name="is_featured_home" value="1" @checked(old('is_featured_home', $post->is_featured_home)) class="mt-0.5 h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                    <span class="text-sm"><span class="font-semibold">Hiển thị ở trang chủ</span><br><span class="text-xs text-stone-500">Khối 2 ảnh lớn đầu trang chủ (chỉ lấy 2 bài mới nhất).</span></span>
                </label>
                <label class="flex cursor-pointer items-start gap-3">
                    <input type="hidden" name="is_sidebar_highlight" value="0">
                    <input type="checkbox" name="is_sidebar_highlight" value="1" @checked(old('is_sidebar_highlight', $post->is_sidebar_highlight)) class="mt-0.5 h-4 w-4 rounded border-stone-300 text-wine focus:ring-wine">
                    <span class="text-sm"><span class="font-semibold">Tin nổi bật</span><br><span class="text-xs text-stone-500">Cột “Tin nổi bật” (chỉ lấy 4 bài mới nhất).</span></span>
                </label>
            </div>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-3 text-sm font-bold text-stone-900">Ảnh đại diện</h2>
            <div class="mb-3 overflow-hidden rounded-lg bg-stone-100" x-show="previews.thumbnail" x-cloak>
                <img :src="previews.thumbnail" alt="Xem trước ảnh đại diện" class="aspect-[16/10] w-full object-cover">
            </div>
            <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" @change="preview($event, 'thumbnail')"
                   class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold hover:file:bg-stone-200">
            @error('thumbnail')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            @if ($post->exists && $post->thumbnail)
                <label class="mt-2 flex items-center gap-2 text-xs text-stone-500">
                    <input type="checkbox" name="remove_thumbnail" value="1" class="rounded border-stone-300"> Xóa ảnh hiện tại
                </label>
            @endif
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
            <h2 class="mb-1 text-sm font-bold text-stone-900">Ảnh banner đầu bài</h2>
            <p class="mb-3 text-xs text-stone-500">Ảnh rộng, khuyến nghị tối thiểu 1920×800px.</p>
            <div class="mb-3 overflow-hidden rounded-lg bg-stone-100" x-show="previews.banner_image" x-cloak>
                <img :src="previews.banner_image" alt="Xem trước ảnh banner" class="aspect-[2.37/1] w-full object-cover">
            </div>
            <input type="file" name="banner_image" accept="image/jpeg,image/png,image/webp" @change="preview($event, 'banner_image')"
                   class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-stone-100 file:px-3 file:py-2 file:text-sm file:font-semibold hover:file:bg-stone-200">
            @error('banner_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            @if ($post->exists && $post->banner_image)
                <label class="mt-2 flex items-center gap-2 text-xs text-stone-500">
                    <input type="checkbox" name="remove_banner_image" value="1" class="rounded border-stone-300"> Xóa ảnh hiện tại
                </label>
            @endif
        </section>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn btn-primary flex-1 !py-2.5">Lưu bài viết</button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-light !py-2.5">Hủy</a>
        </div>
    </div>
</form>
