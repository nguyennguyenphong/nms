@php
    $templeTitleName = trim((string) ($templeInfo?->name ?? '')) ?: 'Chùa Long Khánh';
    $templeName = mb_strtoupper($templeTitleName, 'UTF-8');
    $templeAddress = trim((string) ($templeInfo?->address ?? '')) ?: 'Địa chỉ nơi thờ tự đang được cập nhật';
    $abbotName = (string) ($templeInfo?->contact_person ?? '');

    $donorDisplay = $item->isAnonymous
        ? 'Phật tử ẩn danh'
        : trim($item->donorName . ($item->buddhistPhapDanh ? ' (Pháp danh: ' . $item->buddhistPhapDanh . ')' : ''));

    $contactDisplay = collect([$item->donorPhone, $item->donorEmail])
        ->filter(fn ($v) => ! empty($v))
        ->implode(' - ');

    $purposeParts = array_filter([
        $item->fundName,
        $item->eventTitle ? 'Sự kiện: ' . $item->eventTitle : null,
        $item->charityActivityTitle ? 'Hoạt động: ' . $item->charityActivityTitle : null,
    ]);
    $purposeDisplay = ! empty($purposeParts) ? implode(' — ', $purposeParts) : 'Xây dựng tôn tạo nhà chùa';

    $amountValue = (float) ($item->amount ?? 0);
    $amountDisplay = $amountValue > 0
        ? app(\App\Modules\Common\Application\Services\Setting\SystemSettingService::class)->formatCurrency($amountValue, $item->currency ?: null)
        : ($item->paymentReference ?: 'Hiện vật / Phẩm vật');

    $toVietnameseWords = static function (int $number): string {
        if ($number === 0) {
            return 'Không đồng';
        }

        $digits = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
        $units = ['', 'nghìn', 'triệu', 'tỷ', 'nghìn tỷ', 'triệu tỷ'];

        $readTriple = static function (int $num, bool $readZeroHundred) use ($digits): string {
            $hundred = intdiv($num, 100);
            $ten = intdiv($num % 100, 10);
            $unit = $num % 10;
            $parts = [];

            if ($hundred > 0 || $readZeroHundred) {
                $parts[] = $digits[$hundred] . ' trăm';
            }

            if ($ten > 1) {
                $parts[] = $digits[$ten] . ' mươi';
                if ($unit === 1) {
                    $parts[] = 'mốt';
                } elseif ($unit === 5) {
                    $parts[] = 'lăm';
                } elseif ($unit > 0) {
                    $parts[] = $digits[$unit];
                }
            } elseif ($ten === 1) {
                $parts[] = 'mười';
                if ($unit === 5) {
                    $parts[] = 'lăm';
                } elseif ($unit > 0) {
                    $parts[] = $digits[$unit];
                }
            } elseif ($unit > 0) {
                if ($hundred > 0 || $readZeroHundred) {
                    $parts[] = 'lẻ';
                }
                $parts[] = $digits[$unit];
            }

            return implode(' ', $parts);
        };

        $groups = [];
        $temp = $number;
        while ($temp > 0) {
            $groups[] = $temp % 1000;
            $temp = intdiv($temp, 1000);
        }

        $words = [];
        $groupCount = count($groups);
        for ($i = $groupCount - 1; $i >= 0; $i--) {
            $groupVal = $groups[$i];
            if ($groupVal === 0) {
                continue;
            }
            $hasHigher = $i < $groupCount - 1;
            $text = $readTriple($groupVal, $hasHigher);
            if ($units[$i] !== '') {
                $text .= ' ' . $units[$i];
            }
            $words[] = $text;
        }

        $result = trim(implode(' ', $words)) . ' đồng';

        return mb_strtoupper(mb_substr($result, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($result, 1, null, 'UTF-8');
    };

    $amountInWords = $amountValue > 0
        ? $toVietnameseWords((int) round($amountValue))
        : ($item->paymentReference ?: 'Hiện vật / Phẩm vật');

    $dateSource = $item->confirmedAt ?: $item->createdAt;
    try {
        $carbonDate = \Carbon\Carbon::parse($dateSource);
    } catch (\Throwable) {
        $carbonDate = now();
    }
    $day = $carbonDate->format('d');
    $month = $carbonDate->format('m');
    $year = $carbonDate->format('Y');

    $timesFontPath = storage_path('fonts/times.ttf');
    $timesBdPath = storage_path('fonts/timesbd.ttf');
    $timesIPath = storage_path('fonts/timesi.ttf');
    $timesBiPath = storage_path('fonts/timesbi.ttf');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Phiếu Công Đức #{{ $item->id }}</title>
    <style>
        @font-face {
            font-family: 'Times New Roman';
            font-style: normal;
            font-weight: normal;
            src: url('{{ $timesFontPath }}') format('truetype');
        }
        @font-face {
            font-family: 'Times New Roman';
            font-style: normal;
            font-weight: bold;
            src: url('{{ $timesBdPath }}') format('truetype');
        }
        @font-face {
            font-family: 'Times New Roman';
            font-style: italic;
            font-weight: normal;
            src: url('{{ $timesIPath }}') format('truetype');
        }
        @font-face {
            font-family: 'Times New Roman';
            font-style: italic;
            font-weight: bold;
            src: url('{{ $timesBiPath }}') format('truetype');
        }
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        * {
            box-sizing: border-box;
        }
        body, table, td, th, div, p, span, strong {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
        }
        body {
            margin: 0;
            padding: 0;
            color: #111827;
            background-color: #ffffff;
            font-size: 13.5px;
            line-height: 1.45;
        }
        .page-break {
            page-break-before: always;
        }
        .outer-frame {
            width: 100%;
            border-collapse: collapse;
            border: 3px solid #111827;
        }
        .outer-frame-cell {
            padding: 4px;
        }
        .inner-frame {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #111827;
        }

        /* Mặt trước (Bìa ngoài) */
        .cover-col {
            width: 50%;
            height: 168mm;
            vertical-align: top;
            padding: 0;
        }
        .cover-col-left {
            border-right: 1px solid #111827;
        }
        .cover-inner-table {
            width: 100%;
            height: 168mm;
            border-collapse: collapse;
        }
        .cover-top-cell {
            height: 20mm;
            vertical-align: bottom;
            text-align: center;
            padding: 8px 20px 0;
        }
        .cover-mid-cell {
            height: 124mm;
            vertical-align: middle;
            text-align: center;
            padding: 8px 24px;
        }
        .cover-bot-cell {
            height: 24mm;
            vertical-align: top;
            text-align: center;
            padding: 6px 20px 8px;
        }
        .quan-am-box {
            width: 72mm;
            height: 108mm;
            margin: 0 auto;
            border: 1px dashed #6b7280;
            text-align: center;
        }
        .quan-am-img {
            max-width: 72mm;
            max-height: 108mm;
            display: block;
            margin: 0 auto;
        }
        .quan-am-placeholder-text {
            padding-top: 48mm;
            font-size: 12px;
            color: #4b5563;
        }
        .bodhisattva-title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .sangha-top {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .temple-cover-name {
            font-size: 27px;
            font-weight: bold;
            margin: 0 0 22px;
            line-height: 1.3;
        }
        .temple-logo-img {
            max-width: 46mm;
            max-height: 46mm;
            display: block;
            margin: 0 auto;
        }
        .cover-address {
            font-size: 13.5px;
            font-weight: bold;
        }

        /* Mặt sau (Phiếu Công Đức) */
        .cert-layout-table {
            width: 100%;
            height: 168mm;
            border-collapse: collapse;
        }
        .cert-header-cell {
            vertical-align: top;
            text-align: center;
            padding: 16px 32px 6px;
        }
        .cert-body-cell {
            vertical-align: middle;
            padding: 4px 36px;
        }
        .cert-footer-cell {
            vertical-align: bottom;
            padding: 6px 36px 16px;
        }
        .cert-sangha {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
        }
        .cert-temple {
            font-size: 20px;
            font-weight: bold;
            margin: 2px 0;
        }
        .cert-address {
            font-size: 12.5px;
            margin: 0 0 8px;
        }
        .cert-heading {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin: 4px 0 8px;
        }
        .field-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .field-label {
            width: 1%;
            white-space: nowrap;
            font-weight: bold;
            font-size: 14.5px;
            padding-right: 6px;
            vertical-align: bottom;
        }
        .field-value {
            border-bottom: 1px dotted #111827;
            font-weight: bold;
            font-size: 14.5px;
            padding: 0 6px 2px;
            vertical-align: bottom;
        }
        .blessing {
            text-align: center;
            margin: 16px 0 4px;
        }
        .blessing-line-1 {
            font-size: 14.5px;
            margin: 0 0 3px;
        }
        .blessing-line-2 {
            font-size: 21px;
            font-style: italic;
            font-weight: bold;
            margin: 0 0 5px;
        }
        .blessing-line-3 {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
        }
        .cert-footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-left {
            width: 35%;
            vertical-align: bottom;
            font-size: 11.5px;
            white-space: nowrap;
        }
        .footer-center {
            width: 30%;
            vertical-align: bottom;
            text-align: center;
        }
        .footer-right {
            width: 35%;
            vertical-align: bottom;
            text-align: center;
        }
        .phuc-tue-badge {
            display: inline-block;
            border: 1.5px solid #111827;
            padding: 5px 18px;
            font-size: 16px;
            font-weight: bold;
            font-style: italic;
        }
        .date-line {
            font-size: 13px;
            font-style: italic;
            margin-bottom: 3px;
        }
        .abbot-title {
            font-size: 14px;
            font-weight: bold;
        }
        .signature-space {
            height: 22mm;
        }
        .abbot-name {
            font-size: 13.5px;
            font-weight: bold;
            font-style: italic;
        }
    </style>
</head>
<body>
    {{-- MẶT TRƯỚC (TRANG 1) --}}
    <table class="outer-frame">
        <tr>
            <td class="outer-frame-cell">
                <table class="inner-frame">
                    <tr>
                        <td class="cover-col cover-col-left">
                            <table class="cover-inner-table">
                                <tr>
                                    <td class="cover-top-cell"></td>
                                </tr>
                                <tr>
                                    <td class="cover-mid-cell">
                                        @if(!empty($quanAmImagePath) && is_file($quanAmImagePath))
                                            <img class="quan-am-img" src="{{ $quanAmImagePath }}" alt="Quan Thế Âm Bồ Tát"/>
                                        @else
                                            <div class="quan-am-box">
                                                <div class="quan-am-placeholder-text">Hình Quan Thế Âm Bồ Tát</div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cover-bot-cell">
                                        <div class="bodhisattva-title">NAM MÔ QUAN THẾ ÂM BỒ TÁT</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td class="cover-col">
                            <table class="cover-inner-table">
                                <tr>
                                    <td class="cover-top-cell">
                                        <p class="sangha-top">GIÁO HỘI PHẬT GIÁO VIỆT NAM</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cover-mid-cell">
                                        <div class="temple-cover-name">{{ $templeName }}</div>
                                        @if(!empty($templeLogoPath) && is_file($templeLogoPath))
                                            <img class="temple-logo-img" src="{{ $templeLogoPath }}" alt="{{ $templeName }}"/>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cover-bot-cell">
                                        <div class="cover-address">{{ $templeAddress }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- MẶT SAU (TRANG 2) --}}
    <table class="outer-frame page-break">
        <tr>
            <td class="outer-frame-cell">
                <table class="inner-frame">
                    <tr>
                        <td style="padding: 0;">
                            <table class="cert-layout-table">
                                <tr>
                                    <td class="cert-header-cell">
                                        <p class="cert-sangha">GIÁO HỘI PHẬT GIÁO VIỆT NAM</p>
                                        <p class="cert-temple">{{ $templeName }}</p>
                                        <p class="cert-address">{{ $templeAddress }}</p>
                                        <div class="cert-heading">PHIẾU CÔNG ĐỨC</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cert-body-cell">
                                        <table class="field-table">
                                            <tr>
                                                <td class="field-label">Ghi nhận công đức của Phật tử:</td>
                                                <td class="field-value">{{ $donorDisplay }}</td>
                                            </tr>
                                        </table>

                                        <table class="field-table">
                                            <tr>
                                                <td class="field-label">Địa chỉ / Liên hệ:</td>
                                                <td class="field-value">{{ $contactDisplay }}</td>
                                            </tr>
                                        </table>

                                        <table class="field-table">
                                            <tr>
                                                <td class="field-label">Đã phát tâm công đức vào việc:</td>
                                                <td class="field-value">{{ $purposeDisplay }}</td>
                                            </tr>
                                        </table>

                                        @if($amountValue > 0)
                                            <table class="field-table">
                                                <tr>
                                                    <td class="field-label">Số tiền là:</td>
                                                    <td class="field-value" style="width: 34%;">{{ $amountDisplay }}</td>
                                                    <td class="field-label" style="padding-left: 12px;">Bằng chữ:</td>
                                                    <td class="field-value">{{ $amountInWords }}</td>
                                                </tr>
                                            </table>
                                        @else
                                            <table class="field-table">
                                                <tr>
                                                    <td class="field-label">Hiện vật / Hình thức:</td>
                                                    <td class="field-value">{{ $amountDisplay }}</td>
                                                </tr>
                                            </table>
                                        @endif

                                        @if(!empty($item->dedicationNote))
                                            <table class="field-table">
                                                <tr>
                                                    <td class="field-label">Lời hồi hướng:</td>
                                                    <td class="field-value">{{ $item->dedicationNote }}</td>
                                                </tr>
                                            </table>
                                        @endif

                                        <div class="blessing">
                                            <p class="blessing-line-1">Nguyện cầu Phật Tổ chứng minh, độ trì tín chủ Gia Đình</p>
                                            <p class="blessing-line-2">An Khang Thịnh Vượng!</p>
                                            <p class="blessing-line-3">NAM MÔ CÔNG ĐỨC LÂM BỒ TÁT MA HA TÁT TÁC ĐẠI CHỨNG MINH</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="cert-footer-cell">
                                        <table class="cert-footer-table">
                                            <tr>
                                                <td class="footer-left">
                                                    Đã ghi vào Sổ Vàng Công Đức số <strong>#{{ $item->id }}</strong>/{{ $year }}
                                                </td>
                                                <td class="footer-center">
                                                    <span class="phuc-tue-badge">Phúc Tuệ Song Tu</span>
                                                </td>
                                                <td class="footer-right">
                                                    <div class="date-line">{{ $templeTitleName }}, ngày {{ $day }} tháng {{ $month }} năm {{ $year }}</div>
                                                    <div class="abbot-title">TRỤ TRÌ</div>
                                                    <div class="signature-space"></div>
                                                    @if($abbotName !== '')
                                                        <div class="abbot-name">{{ $abbotName }}</div>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
