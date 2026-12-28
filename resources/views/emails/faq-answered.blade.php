<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giải đáp thắc mắc Phật pháp</title>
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
                                Ban Hoằng Pháp — Tham Vấn &amp; Giải Đáp Phật Pháp
                            </div>
                            <h1 style="margin:8px 0 0; font-size:21px; font-weight:700; color:#ffffff;">
                                {{ $templeName }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px; background-color:#fffdf9;">
                            <p style="margin:0 0 8px; font-size:15px; font-weight:700; color:#7c2d12;">
                                Nam Mô A Di Đà Phật!
                            </p>
                            <p style="margin:0 0 14px; font-size:16px; font-weight:700; color:#5c1d0c;">
                                Kính chào đạo hữu {{ $faq->asker_name ?: 'Liên hữu' }},
                            </p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.7; color:#4b3f39;">
                                Trân trọng tri ân đạo hữu đã gửi tâm thư tham vấn về đạo tràng. Ban Hoằng pháp <strong>{{ $templeName }}</strong> xin hoan hỷ chia sẻ lời giải đáp theo tinh thần Chánh pháp đối với câu hỏi của đạo hữu trong chuyên mục <strong>{{ $categoryLabel }}</strong>:
                            </p>

                            <div style="padding:16px 18px; border-left:4px solid #7c2d12; border-radius:8px; background-color:#faf5eb; margin-bottom:16px;">
                                <div style="font-size:11px; color:#856d57; margin-bottom:6px; text-transform:uppercase; letter-spacing:1px; font-weight:700;">
                                    Câu hỏi của đạo hữu
                                </div>
                                <p style="margin:0; font-size:14px; line-height:1.65; color:#2c221e; font-weight:600;">
                                    {{ $faq->question }}
                                </p>
                            </div>

                            <div style="padding:18px 20px; border:1px dashed #d4a853; border-radius:12px; background-color:#ffffff;">
                                <div style="font-size:11px; color:#856d57; margin-bottom:8px; text-transform:uppercase; letter-spacing:1px; font-weight:700;">
                                    Lời giải đáp từ Ban Hoằng pháp
                                </div>
                                <div style="font-size:14px; line-height:1.75; color:#2c221e;">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>

                            <p style="margin:20px 0 0; font-size:13.5px; line-height:1.7; color:#5c4b3f; font-style:italic;">
                                Kính chúc đạo hữu cùng gia quyến thân tâm thường an lạc, Bồ-đề tâm kiên cố, tinh tấn trên bước đường tu học Phật pháp.
                            </p>

                            <div style="margin-top:22px; text-align:center;">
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
                                    <td style="padding:4px 0; font-weight:700;">Thời gian hồi đáp</td>
                                    <td style="padding:4px 0;">{{ $answeredAt }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:16px 24px; background-color:#f3ead8; border-top:2px solid #d4a853; color:#5c4b3f; font-size:12px; line-height:1.6;">
                            Nam Mô A Di Đà Phật.<br>
                            Thư hồi đáp tự động từ Ban Hoằng pháp — {{ $templeName }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
