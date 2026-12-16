<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f5efe4; color:#2c221e; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f5efe4; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px; background-color:#ffffff; border-radius:14px; overflow:hidden; border:1px solid #e2d5be;">
                    <tr>
                        <td align="center" style="padding:10px 20px; background-color:#451408; border-bottom:2px solid #d4a853; font-size:11px; letter-spacing:1.4px; font-weight:700; color:#fde68a; text-transform:uppercase;">
                            Nam Mô Bổn Sư Thích Ca Mâu Ni Phật
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:26px 24px 22px; background-color:#5c1d0c; color:#ffffff;">
                            <div style="display:inline-block; padding:4px 12px; border:1px solid #d4a853; border-radius:999px; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#fde68a; font-weight:600;">
                                Thông báo Phật sự
                            </div>
                            <h1 style="margin:10px 0 4px; font-size:23px; font-weight:700; color:#ffffff;">{{ $templeName }}</h1>
                            @if(!empty($templeSlogan))
                                <p style="margin:0; font-size:13px; color:#fed7aa; font-style:italic;">{{ $templeSlogan }}</p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px; background-color:#fffdf9;">
                            <p style="margin:0 0 12px; font-size:15px; font-weight:700; color:#5c1d0c;">
                                {{ $greeting }}
                            </p>
                            <h2 style="margin:0 0 16px; font-size:18px; line-height:1.4; color:#7c2d12; border-bottom:1px solid #e8dcc8; padding-bottom:10px;">
                                &#9784; {{ $campaignTitle }}
                            </h2>
                            <div style="font-size:14px; line-height:1.75; color:#3d312b;">
                                {!! $htmlBody !!}
                            </div>
                            <div style="margin-top:24px; padding:14px 18px; background-color:#fbf4e4; border-radius:10px; border:1px solid #ead7b0; text-align:center;">
                                <p style="margin:0 0 4px; font-size:13px; line-height:1.6; color:#5c1d0c; font-style:italic;">
                                    Kính chúc quý vị cùng gia đình thân tâm thường an lạc, vạn sự cát tường.
                                </p>
                                <p style="margin:0; font-size:12px; font-weight:700; color:#9a3412;">
                                    Nam Mô Hoan Hỷ Tạng Bồ Tát Ma Ha Tát.
                                </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 28px; background-color:#f3ead8; border-top:2px solid #d4a853; font-size:12px; line-height:1.65; color:#5c4b3f; text-align:center;">
                            <div style="font-weight:700; color:#451408; font-size:13px; margin-bottom:4px;">{{ $templeName }}</div>
                            @if(!empty($templeAddress))
                                <div>{{ $templeAddress }}</div>
                            @endif
                            @if(!empty($unsubscribeUrl))
                                <div style="margin-top:12px; padding-top:12px; border-top:1px solid #dfd1b8;">
                                    <a href="{{ $unsubscribeUrl }}" style="color:#7c2d12; text-decoration:underline; font-weight:700;">
                                        {{ $unsubscribeLabel }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
