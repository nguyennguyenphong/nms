<!DOCTYPE html>
<html lang="{{ $locale ?? 'vi' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subjectLine }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f8f5ef; color:#1f2937; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8f5ef; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px; background-color:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #e7dfd0;">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding:28px 24px; background-color:#7c2d12; color:#ffffff;">
                            <div style="font-size:12px; letter-spacing:1.5px; text-transform:uppercase; color:#fed7aa; font-weight:600;">
                                {{ $frequencyLabel }}
                            </div>
                            <h1 style="margin:8px 0 4px; font-size:22px; line-height:1.3; font-weight:700; color:#ffffff;">
                                {{ $templeName }}
                            </h1>
                            @if(!empty($templeSlogan))
                                <p style="margin:0; font-size:13px; color:#ffedd5;">{{ $templeSlogan }}</p>
                            @endif
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding:28px 28px 16px;">
                            <p style="margin:0 0 12px; font-size:16px; font-weight:600; color:#111827;">
                                {{ $greeting }}
                            </p>
                            <p style="margin:0; font-size:14px; line-height:1.65; color:#4b5563;">
                                {{ $introText }}
                            </p>
                        </td>
                    </tr>

                    <!-- Content Sections -->
                    @forelse($sections as $section)
                        <tr>
                            <td style="padding:12px 28px;">
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-top:2px solid #f3e8d6; padding-top:16px;">
                                    <tr>
                                        <td style="padding-bottom:12px;">
                                            <h2 style="margin:0; font-size:16px; font-weight:700; color:#9a3412;">
                                                {{ $section['title'] }}
                                            </h2>
                                        </td>
                                    </tr>
                                    @foreach($section['items'] as $item)
                                        <tr>
                                            <td style="padding:10px 14px; margin-bottom:10px; background-color:#fdfbf7; border:1px solid #f1e7d5; border-radius:10px;">
                                                <div style="font-size:15px; font-weight:600; color:#1f2937; margin-bottom:4px;">
                                                    @if(!empty($item['url']))
                                                        <a href="{{ $item['url'] }}" style="color:#9a3412; text-decoration:none;">{{ $item['title'] }}</a>
                                                    @else
                                                        {{ $item['title'] }}
                                                    @endif
                                                </div>
                                                @if(!empty($item['meta']))
                                                    <div style="font-size:12px; color:#78716c; margin-bottom:6px;">
                                                        {{ $item['meta'] }}
                                                    </div>
                                                @endif
                                                @if(!empty($item['summary']))
                                                    <p style="margin:0 0 6px; font-size:13px; line-height:1.55; color:#4b5563;">
                                                        {{ $item['summary'] }}
                                                    </p>
                                                @endif
                                                @if(!empty($item['url']))
                                                    <a href="{{ $item['url'] }}" style="font-size:12px; font-weight:600; color:#b45309; text-decoration:underline;">
                                                        {{ $readMoreLabel }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr><td style="height:8px;"></td></tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td style="padding:16px 28px;">
                                <div style="padding:16px; background-color:#fdfbf7; border:1px dashed #d6c7b2; border-radius:10px; font-size:14px; color:#57534e; text-align:center;">
                                    {{ $emptyText }}
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 28px; background-color:#faf6ef; border-top:1px solid #e7dfd0; font-size:12px; line-height:1.6; color:#6b7280; text-align:center;">
                            <div style="font-weight:600; color:#374151; margin-bottom:4px;">{{ $templeName }}</div>
                            @if(!empty($templeAddress))
                                <div>{{ $templeAddress }}</div>
                            @endif
                            @if(!empty($templeContact))
                                <div>{{ $templeContact }}</div>
                            @endif
                            @if(!empty($unsubscribeUrl))
                                <div style="margin-top:12px; padding-top:12px; border-top:1px solid #e7dfd0;">
                                    {{ $unsubscribeHint }}
                                    <a href="{{ $unsubscribeUrl }}" style="color:#9a3412; text-decoration:underline; font-weight:600;">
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
