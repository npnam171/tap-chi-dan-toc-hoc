(function () {
    var BASE = '__BASE__';
    function fold(s) {
        return s.replace(/đ/g, 'd').replace(/Đ/g, 'D').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
    }
    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    var q = (new URLSearchParams(location.search).get('q') || '').trim().slice(0, 100);
    var inputs = document.querySelectorAll('input[name="q"]');
    inputs.forEach(function (i) { i.value = q; });
    if (!q) return;
    document.title = 'Tìm kiếm: ' + q + document.title.replace(/^Tìm kiếm/, '');
    var box = document.querySelector('section.bg-cream .mx-auto');
    if (!box) return;
    fetch(BASE + '/search-index.json').then(function (r) { return r.json(); }).then(function (items) {
        var k = fold(q);
        var res = items.filter(function (it) { return it.hay.indexOf(k) !== -1; });
        if (!res.length) {
            box.innerHTML = '<p class="py-16 text-center text-stone-500">Không tìm thấy bài viết nào phù hợp với “<strong>' + esc(q) + '</strong>”.</p>';
            return;
        }
        var cards = res.map(function (p) {
            return '<article class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:shadow-lg">' +
                '<a href="' + esc(p.url) + '" class="block aspect-[16/10] overflow-hidden bg-stone-200"><img src="' + esc(p.thumb) + '" alt="' + esc(p.title) + '" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"></a>' +
                '<div class="flex flex-1 flex-col p-5">' +
                (p.category ? '<a href="' + esc(p.category_url) + '" class="text-[11px] font-bold uppercase tracking-wider text-bronze">' + esc(p.category) + '</a>' : '') +
                '<h3 class="mt-1.5 font-serif text-lg font-bold leading-snug text-stone-900"><a href="' + esc(p.url) + '" class="transition hover:text-wine">' + esc(p.title) + '</a></h3>' +
                (p.excerpt ? '<p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">' + esc(p.excerpt) + '</p>' : '') +
                '<p class="mt-auto pt-4 text-xs text-stone-500">' + esc(p.date) + '</p></div></article>';
        }).join('');
        box.innerHTML = '<p class="mb-6 text-sm text-stone-600">Tìm thấy <strong>' + res.length + '</strong> bài viết cho “<strong>' + esc(q) + '</strong>”.</p>' +
            '<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">' + cards + '</div>';
    });
})();
