#!/usr/bin/env bash
# Xuất lại website tĩnh từ dữ liệu HIỆN TẠI trên máy (bài đã tắt sẽ không còn) rồi đẩy lên GitHub Pages.
# Dùng:  bash scripts/publish-pages.sh
set -euo pipefail
cd "$(dirname "$0")/.."

ORIGIN="http://127.0.0.1:8000"
BASE="/tap-chi-dan-toc-hoc"
STARTED=""

if ! curl -s -o /dev/null -m 3 "$ORIGIN/"; then
  APP_URL="$ORIGIN" php artisan serve --host=127.0.0.1 --port=8000 >/dev/null 2>&1 &
  STARTED=$!
  sleep 4
fi
trap '[ -n "$STARTED" ] && kill "$STARTED" 2>/dev/null || true' EXIT

php artisan site:search-index
python3 scripts/export_static.py --origin "$ORIGIN" --base "$BASE"

if [ "${NO_GIT:-}" = "1" ]; then echo "Bỏ qua git (NO_GIT=1)"; exit 0; fi
git add -A
git diff --cached --quiet && { echo "Không có thay đổi để đăng."; exit 0; }
git commit -m "Cập nhật bản tĩnh $(date '+%d/%m/%Y %H:%M')"
git push
echo "Xong. Đợi 1-2 phút rồi mở https://npnam171.github.io/tap-chi-dan-toc-hoc/"
