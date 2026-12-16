<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mã xác thực hai bước (2FA)</title>
</head>
<body style="margin:0; padding:0; background-color:#f5efe4; color:#2c221e; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f5efe4; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; background-color:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2d5be;">
                    <tr>
                        <td align="center" style="padding:10px 20px; background-color:#451408; border-bottom:2px solid #d4a853; font-size:11px; letter-spacing:1.4px; font-weight:700; color:#fde68a; text-transform:uppercase;">
                            Nam Mô Bổn Sư Thích Ca Mâu Ni Phật
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:24px; background-color:#5c1d0c; color:#ffffff;">
                            <div style="font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#fde68a; font-weight:600;">
                                Bảo mật đăng nhập · Xác thực hai bước (2FA)
                            </div>
                            <h1 style="margin:8px 0 0; font-size:21px; font-weight:700; color:#ffffff;">
                                {{ config('app.name') }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px; background-color:#fffdf9;">
                            <p style="margin:0 0 12px; font-size:16px; font-weight:700; color:#5c1d0c;">
                                Kính chào {{ $user->username }},
                            </p>
                            <p style="margin:0 0 22px; font-size:14px; line-height:1.65; color:#4b3f39;">
                                Tài khoản của quý vị đang bật tính năng <strong>Xác thực hai bước (2FA)</strong>.
                                Vui lòng nhập mã OTP dưới đây để hoàn tất đăng nhập hệ thống:
                            </p>
                            <div style="padding:20px; border:1px dashed #d4a853; border-radius:12px; background-color:#faf5eb; text-align:center;">
                                <p style="margin:0; color:#7c2d12; font-size:32px; font-weight:700; letter-spacing:8px;">{{ $otp }}</p>
                                <p style="margin:10px 0 0; color:#b91c1c; font-size:13px;">Mã xác thực có hiệu lực trong {{ $expiresIn }} phút.</p>
                            </div>
                            <p style="margin:20px 0 0; color:#6b5b4d; font-size:13px; line-height:1.6;">
                                Nếu quý vị không thực hiện thao tác đăng nhập này, hãy đổi mật khẩu ngay lập tức và không chia sẻ mã OTP với bất kỳ ai.
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:20px; border-top:1px solid #e8dcc8; color:#6b5b4d; font-size:12px;">
                                <tr><td style="padding:10px 0 4px; font-weight:700;">Thời gian</td><td style="padding:10px 0 4px;">{{ $time }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:700;">Địa chỉ IP</td><td style="padding:4px 0;">{{ $ip }}</td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:16px 24px; background-color:#f3ead8; border-top:2px solid #d4a853; color:#5c4b3f; font-size:12px;">
                            Email bảo mật tự động từ hệ thống {{ config('app.name') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
