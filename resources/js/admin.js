import Alpine from 'alpinejs';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

/** Chuyển tiêu đề tiếng Việt thành slug: "Cồng chiêng Ê Đê" -> "cong-chieng-e-de" */
export function slugify(text) {
    return String(text || '')
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

/** Form bài viết: tự sinh slug + xem trước ảnh. */
Alpine.data('postForm', (config = {}) => ({
    title: config.title || '',
    slug: config.slug || '',
    slugTouched: !!config.slug,
    previews: { thumbnail: config.thumbnail || null, banner_image: config.banner || null },

    onTitle() {
        if (!this.slugTouched) {
            this.slug = slugify(this.title);
        }
    },
    onSlug() {
        this.slugTouched = this.slug !== '';
        this.slug = slugify(this.slug);
    },
    preview(event, field) {
        const file = event.target.files && event.target.files[0];
        if (file) {
            this.previews[field] = URL.createObjectURL(file);
        }
    },
}));

/** Xem trước một ảnh (slide, banner, ảnh bìa...). */
Alpine.data('imagePreview', (current = null, focus = 72) => ({
    src: current,
    focus,
    pick(event) {
        const file = event.target.files && event.target.files[0];
        if (file) {
            this.src = URL.createObjectURL(file);
        }
    },
}));

/** Menu sidebar admin trên mobile. */
Alpine.data('adminShell', () => ({ open: false }));

/**
 * Khởi tạo Quill cho mọi phần tử [data-quill].
 *  data-input   : selector của <input type="hidden"> chứa HTML
 *  data-upload  : URL nhận ảnh chèn trong bài (POST, trả về {url})
 */
function initEditors() {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    document.querySelectorAll('[data-quill]').forEach((el) => {
        const input = document.querySelector(el.dataset.input);
        const uploadUrl = el.dataset.upload;
        if (!input) return;

        const quill = new Quill(el, {
            theme: 'snow',
            placeholder: 'Nhập nội dung...',
            modules: {
                toolbar: {
                    container: [
                        [{ header: [2, 3, false] }],
                        ['bold', 'italic', 'underline', 'blockquote'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ align: [] }],
                        ['link', 'image'],
                        ['clean'],
                    ],
                    handlers: {
                        image() {
                            if (!uploadUrl) return;
                            const picker = document.createElement('input');
                            picker.type = 'file';
                            picker.accept = 'image/*';
                            picker.onchange = async () => {
                                const file = picker.files && picker.files[0];
                                if (!file) return;

                                const body = new FormData();
                                body.append('image', file);

                                try {
                                    const res = await fetch(uploadUrl, {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                                        body,
                                    });
                                    if (!res.ok) throw new Error('HTTP ' + res.status);
                                    const data = await res.json();
                                    const range = quill.getSelection(true);
                                    quill.insertEmbed(range.index, 'image', data.url, 'user');
                                    quill.setSelection(range.index + 1, 0, 'silent');
                                } catch (e) {
                                    window.alert('Tải ảnh lên thất bại. Ảnh cần là JPG/PNG/WEBP/GIF và nhỏ hơn 8MB.');
                                }
                            };
                            picker.click();
                        },
                    },
                },
            },
        });

        if (input.value) {
            quill.setContents(quill.clipboard.convert({ html: input.value }), 'silent');
        }

        const form = input.closest('form');
        const sync = () => {
            input.value = quill.root.innerHTML;
        };
        quill.on('text-change', sync);
        form?.addEventListener('submit', sync);
    });
}

window.Alpine = Alpine;
document.addEventListener('DOMContentLoaded', initEditors);
Alpine.start();
