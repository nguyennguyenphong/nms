<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giải đáp câu hỏi Phật pháp</title>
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
                                Hỏi đáp Phật pháp
                            </div>
                            <h1 style="margin:8px 0 0; font-size:21px; font-weight:700; color:#ffffff;">
                                {{ $templeName }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px; background-color:#fffdf9;">
                            <p style="margin:0 0 12px; font-size:16px; font-weight:700; color:#5c1d0c;">
                                Kính chào {{ $faq->asker_name ?: 'Quý Phật tử' }},
                            </p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.65; color:#4b3f39;">
                                Ban Hoằng pháp {{ $templeName }} đã tiếp nhận và giải đáp câu hỏi của Quý vị trong chuyên mục <strong>{{ $categoryLabel }}</strong>:
                            </p>

                            <div style="padding:16px 18px; border-left:4px solid #7c2d12; border-radius:8px; background-color:#faf5eb; margin-bottom:16px;">
                                <div style="font-size:11px; color:#856d57; margin-bottom:6px; text-transform:uppercase; letter-spacing:1px; font-weight:700;">
                                    Câu hỏi của Quý vị
                                </div>
                                <p style="margin:0; font-size:14px; line-height:1.6; color:#2c221e; font-weight:600;">
                                    {{ $faq->question }}
                                </p>
                            </div>

                            <div style="padding:18px; border:1px dashed #d4a853; border-radius:12px; background-color:#ffffff;">
                                <div style="font-size:11px; color:#856d57; margin-bottom:8px; text-transform:uppercase; letter-spacing:1px; font-weight:700;">
                                    Nội dung giải đáp
                                </div>
                                <div style="font-size:14px; line-height:1.7; color:#2c221e;">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>

                            <div style="margin-top:24px; text-align:center;">
                                <a href="{{ $faqUrl }}" style="display:inline-block; background-color:#7c2d12; color:#ffffff; text-decoration:none; padding:12px 22px; border-radius:8px; font-size:14px; font-weight:600;">
                                    Xem thêm tại Cổng Hỏi đáp Phật pháp
                                </a>
                            </div>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:24px; border-top:1px solid #e8dcc8; color:#6b5b4d; font-size:12px;">
                                <tr>
                                    <td style="padding:10px 0 4px; font-weight:700;">Chuyên mục</td>
                                    <td style="padding:10px 0 4px;">{{ $categoryLabel }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:4px 0; font-weight:700;">Thời gian giải đáp</td>
                                    <td style="padding:4px 0;">{{ $answeredAt }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:16px 24px; background-color:#f3ead8; border-top:2px solid #d4a853; color:#5c4b3f; font-size:12px;">
                            Nam Mô A Di Đà Phật. Email tự động từ {{ $templeName }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
