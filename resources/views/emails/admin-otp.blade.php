<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mã OTP đặt lại mật khẩu</title>
</head>
<body style="margin:0; padding:24px; background:#f1f5f9; color:#334155; font-family:Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; overflow:hidden; background:#fff; border-radius:16px;">
                    <tr>
                        <td align="center" style="padding:28px; background:#0f172a; color:#fff; font-size:20px; font-weight:700;">
                            {{ config('app.name') }} · Quản trị
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px; font-size:16px; font-weight:700;">Kính chào {{ $user->username }},</p>
                            <p style="margin:0 0 24px; line-height:1.6;">
                                Hệ thống nhận được yêu cầu đặt lại mật khẩu cho tài khoản quản trị của bạn.
                                Hãy nhập mã OTP dưới đây để tiếp tục.
                            </p>
                            <div style="padding:20px; border:1px dashed #cbd5e1; border-radius:12px; background:#f8fafc; text-align:center;">
                                <p style="margin:0; color:#2563eb; font-size:32px; font-weight:700; letter-spacing:8px;">{{ $otp }}</p>
                                <p style="margin:12px 0 0; color:#dc2626; font-size:13px;">Mã có hiệu lực trong {{ $expiresIn }} phút.</p>
                            </div>
                            <p style="margin:24px 0 0; color:#64748b; font-size:13px; line-height:1.6;">
                                Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này. Không chia sẻ mã OTP với bất kỳ ai.
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:24px; border-top:1px solid #e2e8f0; color:#64748b; font-size:12px;">
                                <tr><td style="padding:12px 0 4px; font-weight:700;">Thời gian</td><td style="padding:12px 0 4px;">{{ $time }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:700;">Địa chỉ IP</td><td style="padding:4px 0;">{{ $ip }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:700;">Thiết bị</td><td style="padding:4px 0;">{{ $device }}</td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:18px; border-top:1px solid #e2e8f0; background:#f8fafc; color:#94a3b8; font-size:12px;">
                            Email tự động từ hệ thống {{ config('app.name') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
