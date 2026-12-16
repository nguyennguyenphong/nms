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
                    <!-- Top Invocation Bar -->
                    <tr>
                        <td align="center" style="padding:10px 20px; background-color:#451408; border-bottom:2px solid #d4a853; font-size:11px; letter-spacing:1.4px; font-weight:700; color:#fde68a; text-transform:uppercase;">
                            Nam Mô Bổn Sư Thích Ca Mâu Ni Phật
                        </td>
                    </tr>

                    <!-- Temple Header -->
                    <tr>
                        <td align="center" style="padding:28px 24px 24px; background-color:#5c1d0c; color:#ffffff;">
                            <div style="display:inline-block; padding:4px 12px; border:1px solid #d4a853; border-radius:999px; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#fde68a; font-weight:600;">
                                Bản tin Phật sự · {{ $frequencyLabel }}
                            </div>
                            <h1 style="margin:12px 0 4px; font-size:24px; line-height:1.3; font-weight:700; color:#ffffff;">
                                {{ $templeName }}
                            </h1>
                            @if(!empty($templeSlogan))
                                <p style="margin:0; font-size:13px; color:#fed7aa; font-style:italic;">{{ $templeSlogan }}</p>
                            @endif
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding:28px 28px 16px; background-color:#fffdf9;">
                            <p style="margin:0 0 12px; font-size:16px; font-weight:700; color:#5c1d0c;">
                                {{ $greeting }}
                            </p>
                            <p style="margin:0; font-size:14px; line-height:1.7; color:#4b3f39;">
                                {{ $introText }}
                            </p>
                        </td>
                    </tr>

                    <!-- Content Sections -->
                    @forelse($sections as $section)
                        <tr>
                            <td style="padding:10px 28px 14px; background-color:#fffdf9;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-top:1px solid #e8dcc8; padding-top:16px;">
                                    <tr>
                                        <td style="padding-bottom:12px;">
                                            <h2 style="margin:0; font-size:16px; font-weight:700; color:#7c2d12; letter-spacing:0.2px;">
                                                &#9784; {{ $section['title'] }}
                                            </h2>
                                        </td>
                                    </tr>
                                    @foreach($section['items'] as $item)
                                        <tr>
                                            <td style="padding:14px 16px; background-color:#faf5eb; border:1px solid #eadec9; border-left:4px solid #b45309; border-radius:8px;">
                                                <div style="font-size:15px; font-weight:700; color:#2c221e; margin-bottom:4px; line-height:1.4;">
                                                    @if(!empty($item['url']))
                                                        <a href="{{ $item['url'] }}" style="color:#7c2d12; text-decoration:none;">{{ $item['title'] }}</a>
                                                    @else
                                                        {{ $item['title'] }}
                                                    @endif
                                                </div>
                                                @if(!empty($item['meta']))
                                                    <div style="font-size:12px; color:#856d57; margin-bottom:6px;">
                                                        {{ $item['meta'] }}
                                                    </div>
                                                @endif
                                                @if(!empty($item['summary']))
                                                    <p style="margin:0 0 8px; font-size:13px; line-height:1.6; color:#4b3f39;">
                                                        {{ $item['summary'] }}
                                                    </p>
                                                @endif
                                                @if(!empty($item['url']))
                                                    <a href="{{ $item['url'] }}" style="display:inline-block; font-size:12px; font-weight:700; color:#9a3412; text-decoration:underline;">
                                                        {{ $readMoreLabel }} &rarr;
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr><td style="height:10px;"></td></tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td style="padding:16px 28px; background-color:#fffdf9;">
                                <div style="padding:18px; background-color:#faf5eb; border:1px dashed #d6c4a5; border-radius:10px; font-size:14px; color:#6b5b4d; text-align:center; line-height:1.6;">
                                    {{ $emptyText }}
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <!-- Dharma Blessing -->
                    <tr>
                        <td style="padding:16px 28px 24px; background-color:#fffdf9;">
                            <div style="padding:14px 18px; background-color:#fbf4e4; border-radius:10px; border:1px solid #ead7b0; text-align:center;">
                                <p style="margin:0 0 4px; font-size:13px; line-height:1.6; color:#5c1d0c; font-style:italic;">
                                    Kính chúc quý vị cùng gia đình thân tâm thường an lạc, phước huệ trang nghiêm, vạn sự cát tường.
                                </p>
                                <p style="margin:0; font-size:12px; font-weight:700; color:#9a3412;">
                                    Nam Mô Hoan Hỷ Tạng Bồ Tát Ma Ha Tát.
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 28px; background-color:#f3ead8; border-top:2px solid #d4a853; font-size:12px; line-height:1.65; color:#5c4b3f; text-align:center;">
                            <div style="font-weight:700; color:#451408; font-size:13px; margin-bottom:4px;">{{ $templeName }}</div>
                            @if(!empty($templeAddress))
                                <div>{{ $templeAddress }}</div>
                            @endif
                            @if(!empty($templeContact))
                                <div>{{ $templeContact }}</div>
                            @endif
                            @if(!empty($unsubscribeUrl))
                                <div style="margin-top:12px; padding-top:12px; border-top:1px solid #dfd1b8;">
                                    {{ $unsubscribeHint }}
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
