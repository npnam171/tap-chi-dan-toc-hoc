<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Không tìm thấy trang | {{ config('app.name') }}</title>
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#6e1418;color:#fff;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:24px}
        h1{font-size:96px;margin:0;color:#f2b705;font-family:Georgia,serif;line-height:1}
        p{margin:12px 0 28px;color:rgba(255,255,255,.85)}
        a{display:inline-block;background:#f2b705;color:#6e1418;padding:10px 24px;border-radius:999px;font-weight:600;text-decoration:none}
    </style>
</head>
<body>
    <div>
        <h1>404</h1>
        <p>Trang bạn tìm không tồn tại hoặc đã được di chuyển.</p>
        <a href="{{ url('/') }}">Về trang chủ</a>
    </div>
</body>
</html>
