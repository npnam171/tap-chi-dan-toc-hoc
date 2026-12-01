#!/usr/bin/env python3
"""Xuất website Laravel đang chạy thành bản tĩnh (thư mục site/) để đưa lên GitHub Pages.

Cách dùng:
    php artisan serve --port=8000            # bật site (APP_URL=http://localhost:8000)
    python3 scripts/export_static.py --base /tap-chi-dan-toc-hoc

--base là đường dẫn con trên GitHub Pages (https://<user>.github.io/<repo>/ -> /<repo>).
Nếu dùng tên miền riêng hoặc repo <user>.github.io thì dùng --base "".
"""
import argparse, json, os, re, shutil, sys, unicodedata, urllib.parse, urllib.request
from html import unescape

ap = argparse.ArgumentParser()
ap.add_argument('--origin', default='http://localhost:8000')
ap.add_argument('--base', default='')
ap.add_argument('--out', default='site')
args = ap.parse_args()
ORIGIN = args.origin.rstrip('/')
BASE = args.base.rstrip('/')
OUT = args.out
ALT_ORIGINS = {ORIGIN, ORIGIN.replace('localhost', '127.0.0.1'), ORIGIN.replace('127.0.0.1', 'localhost')}

def fetch(path):
    req = urllib.request.Request(ORIGIN + path, headers={'User-Agent': 'static-export'})
    try:
        with urllib.request.urlopen(req) as r:
            return r.status, r.headers.get('Content-Type', ''), r.read()
    except urllib.error.HTTPError as e:
        return e.code, e.headers.get('Content-Type', ''), e.read()

def norm_link(u):
    """Trả về đường dẫn nội bộ (có query) hoặc None."""
    u = unescape(u).strip()
    for o in ALT_ORIGINS:
        if u.startswith(o):
            u = u[len(o):] or '/'
    if not u.startswith('/') or u.startswith('//'):
        return None
    return u.split('#')[0]

def page_out_path(url):
    """/chuyen-muc/x?page=2 -> chuyen-muc/x/trang-2/index.html"""
    p = urllib.parse.urlsplit(url)
    q = urllib.parse.parse_qs(p.query)
    path = p.path.strip('/')
    if 'page' in q and q['page'][0] not in ('', '1'):
        path += f"/trang-{int(q['page'][0])}"
    return os.path.join(OUT, path, 'index.html') if path else os.path.join(OUT, 'index.html')

def page_public_url(url):
    p = urllib.parse.urlsplit(url)
    q = urllib.parse.parse_qs(p.query)
    path = p.path.strip('/')
    if 'page' in q and q['page'][0] not in ('', '1'):
        path += f"/trang-{int(q['page'][0])}"
    return BASE + '/' + (path + '/' if path else '')

def is_page(url):
    path = urllib.parse.urlsplit(url).path
    return not os.path.splitext(path)[1] or path.endswith('/')

ATTR = re.compile(r'''(?P<a>\b(?:href|src|action|data-src|poster|content)=)(?P<q>["'])(?P<u>.*?)(?P=q)''', re.S)
SRCSET = re.compile(r'''(srcset=)(["'])(.*?)\2''', re.S)
CSSURL = re.compile(r'''url\((?P<q>["']?)(?P<u>[^)"']+)(?P=q)\)''')

def rewrite_url(u):
    n = norm_link(u)
    if n is None:
        return u
    frag = ''
    if '#' in unescape(u):
        frag = '#' + unescape(u).split('#', 1)[1]
    if is_page(n):
        if urllib.parse.urlsplit(n).path.rstrip('/') == '/tim-kiem':
            return BASE + '/tim-kiem/' + (('?' + urllib.parse.urlsplit(n).query) if urllib.parse.urlsplit(n).query else '') + frag
        return page_public_url(n) + frag
    return BASE + urllib.parse.urlsplit(n).path + frag

def rewrite_html(html):
    def a(m):
        return f"{m['a']}{m['q']}{rewrite_url(m['u'])}{m['q']}"
    html = ATTR.sub(a, html)
    def s(m):
        parts = []
        for part in m.group(3).split(','):
            bits = part.strip().split(' ', 1)
            bits[0] = rewrite_url(bits[0])
            parts.append(' '.join(bits))
        return f"{m.group(1)}{m.group(2)}{', '.join(parts)}{m.group(2)}"
    html = SRCSET.sub(s, html)
    html = CSSURL.sub(lambda m: f"url({m['q']}{rewrite_url(m['u'])}{m['q']})", html)
    return html

def rewrite_css(css):
    return CSSURL.sub(lambda m: f"url({m['q']}{rewrite_url(m['u'])}{m['q']})", css)

def collect(html):
    found = set()
    for m in ATTR.finditer(html):
        n = norm_link(m['u'])
        if n: found.add(n)
    for m in SRCSET.finditer(html):
        for part in m.group(3).split(','):
            n = norm_link(part.strip().split(' ')[0])
            if n: found.add(n)
    for m in CSSURL.finditer(html):
        n = norm_link(m['u'])
        if n: found.add(n)
    return found

def save(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'wb') as f:
        f.write(data)

if os.path.isdir(OUT):
    shutil.rmtree(OUT)
os.makedirs(OUT)

queue = ['/', '/tim-kiem', '/gioi-thieu']
seen = set()
skipped = []
while queue:
    url = queue.pop(0)
    if url in seen or url.startswith('/admin') or url.startswith('/dang-nhap') or url.startswith('/login'):
        continue
    seen.add(url)
    st, ct, body = fetch(url)
    if st != 200:
        skipped.append((url, st))
        continue
    path = urllib.parse.urlsplit(url).path
    if 'text/html' in ct:
        html = body.decode('utf-8')
        for n in collect(html):
            if n not in seen:
                # chuẩn hóa query: chỉ giữ ?page=
                p = urllib.parse.urlsplit(n)
                if is_page(n):
                    if p.path.rstrip('/') == '/tim-kiem':
                        continue
                    q = urllib.parse.parse_qs(p.query)
                    n = p.path + (f"?page={q['page'][0]}" if 'page' in q else '')
                queue.append(n)
        html = rewrite_html(html)
        save(page_out_path(url), html.encode('utf-8'))
    else:
        if path.endswith('.css'):
            css = body.decode('utf-8')
            for n in collect(css):
                if n not in seen:
                    queue.append(n)
            body = rewrite_css(css).encode('utf-8')
        save(os.path.join(OUT, path.lstrip('/')), body)

# Trang 404 cho GitHub Pages
st, ct, body = fetch('/__khong-ton-tai__')
if 'text/html' in ct:
    save(os.path.join(OUT, '404.html'), rewrite_html(body.decode('utf-8')).encode('utf-8'))

# Tìm kiếm phía trình duyệt
def fold(s):
    s = unicodedata.normalize('NFD', s.replace('đ', 'd').replace('Đ', 'D'))
    return ''.join(c for c in s if unicodedata.category(c) != 'Mn').lower()

idx_src = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'search-index.json')
if os.path.exists(idx_src):
    items = json.load(open(idx_src, encoding='utf-8'))
    for it in items:
        it['url'] = rewrite_url(it['url'])
        it['category_url'] = rewrite_url(it['category_url']) if it.get('category_url') else ''
        it['thumb'] = rewrite_url(it['thumb'])
        it['hay'] = fold(' '.join([it['title'], it.get('excerpt') or '', it.get('text') or '']))
        it['title_fold'] = fold(it['title'])
        it.pop('text', None)
    save(os.path.join(OUT, 'search-index.json'), json.dumps(items, ensure_ascii=False).encode('utf-8'))
    sp = os.path.join(OUT, 'tim-kiem', 'index.html')
    html = open(sp, encoding='utf-8').read()
    script = open(os.path.join(os.path.dirname(os.path.abspath(__file__)), 'static_search.js'), encoding='utf-8').read()
    script = script.replace('__BASE__', BASE)
    html = html.replace('</body>', f'<script>{script}</script>\n</body>')
    save(sp, html.encode('utf-8'))

save(os.path.join(OUT, '.nojekyll'), b'')
n_files = sum(len(f) for _, _, f in os.walk(OUT))
print(f'Đã xuất {len(seen) - len(skipped)} trang/tệp, tổng {n_files} file vào {OUT}/')
for u, s in skipped:
    print('  bỏ qua', s, u)
