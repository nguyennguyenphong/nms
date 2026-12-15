<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hủy đăng ký nhận email</title>
</head>
<body style="margin:0; padding:24px; background-color:#f8f5ef; color:#1f2937; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <div style="max-width:520px; margin:48px auto; background:#ffffff; border-radius:16px; padding:32px; border:1px solid #e7dfd0; text-align:center;">
        <h1 style="margin:0 0 12px; font-size:20px; color:#7c2d12;">
            {{ $success ? 'Đã hủy đăng ký nhận email' : 'Liên kết không hợp lệ' }}
        </h1>
        <p style="margin:0 0 24px; font-size:14px; line-height:1.6; color:#4b5563;">
            {{ $message }}
        </p>
        <a href="{{ url('/') }}" style="display:inline-block; padding:10px 20px; background:#7c2d12; color:#ffffff; border-radius:8px; text-decoration:none; font-size:14px; font-weight:600;">
            Quay về trang chủ
        </a>
    </div>
</body>
</html>
