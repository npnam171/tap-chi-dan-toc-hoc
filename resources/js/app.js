import Alpine from 'alpinejs';

/**
 * Hero slider (trang chủ): tự chạy, dừng khi rê chuột, có nút trước/sau + dots.
 */
Alpine.data('heroSlider', (total) => ({
    total,
    current: 0,
    timer: null,

    init() {
        this.play();
    },
    next() {
        this.current = (this.current + 1) % this.total;
    },
    prev() {
        this.current = (this.current - 1 + this.total) % this.total;
    },
    go(index) {
        this.current = index;
    },
    play() {
        if (this.total > 1 && !this.timer) {
            this.timer = setInterval(() => this.next(), 5500);
        }
    },
    pause() {
        clearInterval(this.timer);
        this.timer = null;
    },
}));

/**
 * Carousel "ĐỌC NHIỀU". Bề rộng thẻ do CSS quyết định (.pop__item):
 * 1 thẻ / mobile, 2 thẻ / tablet, desktop thẻ cố định theo thiết kế (thấy ~4,2 thẻ).
 * JS chỉ đo bước trượt (bề rộng 1 thẻ) và số thẻ nhìn thấy trọn vẹn.
 */
/**
 * "Đọc nhiều": dải thẻ cuộn ngang. Cảm ứng vuốt theo cuộn gốc của trình duyệt,
 * chuột thì kéo-thả; thả ra sẽ tự dính (snap) vào thẻ gần nhất. Các chấm chỉ báo vị trí.
 */
Alpine.data('popularCarousel', (total) => ({
    total,
    index: 0,
    perView: 1,
    step: 0,
    dragging: false,
    moved: false,
    startX: 0,
    startLeft: 0,

    init() {
        this.$nextTick(() => this.measure());
        window.addEventListener('resize', () => this.measure());
        window.addEventListener('load', () => this.measure());
    },
    get vp() {
        return this.$refs.viewport;
    },
    measure() {
        const first = this.$refs.track && this.$refs.track.firstElementChild;
        if (!first || !this.vp) return;
        this.step = first.offsetWidth;
        this.perView = Math.max(1, Math.floor((this.vp.clientWidth + 2) / this.step));
        this.onScroll();
    },
    get positions() {
        return Math.max(1, this.total - this.perView + 1);
    },
    onScroll() {
        if (!this.step) return;
        const max = this.vp.scrollWidth - this.vp.clientWidth;
        let i = Math.round(this.vp.scrollLeft / this.step);
        if (max > 0 && this.vp.scrollLeft >= max - 2) i = this.positions - 1;
        this.index = Math.max(0, Math.min(i, this.positions - 1));
    },
    go(i) {
        this.vp.scrollTo({ left: i * this.step, behavior: 'smooth' });
    },
    onDown(e) {
        if (e.pointerType !== 'mouse' || e.button !== 0) return; // cảm ứng đã vuốt được bằng cuộn gốc
        this.dragging = true;
        this.moved = false;
        this.startX = e.clientX;
        this.startLeft = this.vp.scrollLeft;
        this.vp.classList.add('is-dragging');
    },
    onMove(e) {
        if (!this.dragging) return;
        const dx = e.clientX - this.startX;
        if (Math.abs(dx) > 5) this.moved = true;
        this.vp.scrollLeft = this.startLeft - dx;
    },
    onUp() {
        if (!this.dragging) return;
        this.dragging = false;
        this.vp.classList.remove('is-dragging');
        const target = Math.round(this.vp.scrollLeft / this.step) * this.step;
        this.vp.scrollTo({ left: target, behavior: 'smooth' });
    },
    onClick(e) {
        // Vừa kéo xong thì không coi là bấm vào thẻ
        if (this.moved) {
            e.preventDefault();
            e.stopPropagation();
            this.moved = false;
        }
    },
}));

window.Alpine = Alpine;
Alpine.start();
