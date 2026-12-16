<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mật khẩu đăng nhập mới</title>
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
                                Cấp lại mật khẩu tài khoản
                            </div>
                            <h1 style="margin:8px 0 0; font-size:21px; font-weight:700; color:#ffffff;">
                                {{ $templeName }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px; background-color:#fffdf9;">
                            <p style="margin:0 0 12px; font-size:16px; font-weight:700; color:#5c1d0c;">
                                Kính chào {{ $user->username }},
                            </p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.65; color:#4b3f39;">
                                Quản trị viên hệ thống đã thực hiện đặt lại mật khẩu cho tài khoản <strong>{{ $user->email }}</strong> theo yêu cầu hỗ trợ.
                                Dưới đây là mật khẩu tạm thời mới của quý vị:
                            </p>
                            <div style="padding:18px; border:1px dashed #d4a853; border-radius:12px; background-color:#faf5eb; text-align:center;">
                                <div style="font-size:12px; color:#856d57; margin-bottom:6px; text-transform:uppercase; letter-spacing:1px;">
                                    Mật khẩu mới
                                </div>
                                <p style="margin:0; color:#7c2d12; font-size:24px; font-weight:700; letter-spacing:2px; font-family:monospace;">
                                    {{ $plainPassword }}
                                </p>
                            </div>
                            <p style="margin:20px 0 0; color:#b91c1c; font-size:13px; line-height:1.6; font-weight:600;">
                                Lưu ý bảo mật: Vui lòng đăng nhập và đổi lại mật khẩu cá nhân ngay sau khi truy cập hệ thống. Không chia sẻ mật khẩu này với bất kỳ ai.
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:20px; border-top:1px solid #e8dcc8; color:#6b5b4d; font-size:12px;">
                                <tr><td style="padding:10px 0 4px; font-weight:700;">Tên đăng nhập</td><td style="padding:10px 0 4px;">{{ $user->username }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:700;">Thời gian thực hiện</td><td style="padding:4px 0;">{{ $resetAt }}</td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:16px 24px; background-color:#f3ead8; border-top:2px solid #d4a853; color:#5c4b3f; font-size:12px;">
                            Email tự động từ hệ thống {{ $templeName }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
