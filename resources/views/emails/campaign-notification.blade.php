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
                    <tr>
                        <td align="center" style="padding:26px 24px; background-color:#7c2d12; color:#ffffff;">
                            <h1 style="margin:0; font-size:21px; font-weight:700; color:#ffffff;">{{ $templeName }}</h1>
                            @if(!empty($templeSlogan))
                                <p style="margin:6px 0 0; font-size:13px; color:#ffedd5;">{{ $templeSlogan }}</p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 14px; font-size:15px; font-weight:600; color:#111827;">
                                {{ $greeting }}
                            </p>
                            <h2 style="margin:0 0 16px; font-size:18px; line-height:1.4; color:#9a3412;">
                                {{ $campaignTitle }}
                            </h2>
                            <div style="font-size:14px; line-height:1.7; color:#374151;">
                                {!! $htmlBody !!}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 28px; background-color:#faf6ef; border-top:1px solid #e7dfd0; font-size:12px; line-height:1.6; color:#6b7280; text-align:center;">
                            <div style="font-weight:600; color:#374151; margin-bottom:4px;">{{ $templeName }}</div>
                            @if(!empty($templeAddress))
                                <div>{{ $templeAddress }}</div>
                            @endif
                            @if(!empty($unsubscribeUrl))
                                <div style="margin-top:12px; padding-top:12px; border-top:1px solid #e7dfd0;">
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
