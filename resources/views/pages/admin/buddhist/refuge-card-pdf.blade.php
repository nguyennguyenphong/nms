@php
    $templeName = mb_strtoupper(trim((string) ($templeInfo?->name ?? '')) ?: 'CHÙA LONG KHÁNH', 'UTF-8');
    $templeAddress = trim((string) ($templeInfo?->address ?? '')) ?: 'Địa chỉ nơi thờ tự đang được cập nhật';
    $abbotName = trim((string) ($templeInfo?->contact_person ?? ''));

    $fullName = $item->getFullName();
    $dharmaName = $item->getDharmaName() ?: '';
    $birthYear = $item->getDateOfBirth()?->format('Y') ?: '';
    $refugeDate = $item->getRefugeDate()?->format('d/m/Y') ?: '';
    $refugeMaster = $item->getRefugeMaster() ?: $abbotName;
    $addressParts = array_filter([
        $item->getAddress(),
        $item->getWard(),
        $item->getCity(),
    ]);
    $fullAddress = ! empty($addressParts) ? implode(', ', $addressParts) : '';

    $timesFontPath = storage_path('fonts/times.ttf');
    $timesBdPath = storage_path('fonts/timesbd.ttf');
    $timesIPath = storage_path('fonts/timesi.ttf');
    $timesBiPath = storage_path('fonts/timesbi.ttf');
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Chứng Điệp Quy Y Tam Bảo - {{ $fullName }}</title>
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
            size: A5 landscape;
            margin: 0;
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
            width: 210mm;
            color: #111827;
        }
        .page-break {
            page-break-before: always;
        }

        /* Trang 1: Mặt trước (Bìa ngoài) - Khổ A5 ngang (1/2 A4: 210mm x 148mm) */
        .front-page {
            position: relative;
            width: 210mm;
            height: 147.5mm;
            background-color: #fde8b2;
            overflow: hidden;
        }
        .front-frame-outer {
            position: absolute;
            top: 6mm;
            left: 6mm;
            width: 196.5mm;
            height: 134mm;
            border: 2.5px solid #991b1b;
            background-color: #fdf0cc;
        }
        .front-frame-inner {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 194mm;
            height: 131.5mm;
            border: 1.5px solid #c99a49;
            background-color: #fef5da;
        }
        .front-divider {
            position: absolute;
            top: 0;
            left: 97mm;
            width: 1.5px;
            height: 131.5mm;
            background-color: #c99a49;
        }
        .front-half-left {
            position: absolute;
            top: 0;
            left: 0;
            width: 97mm;
            height: 131.5mm;
            text-align: center;
        }
        .front-half-right {
            position: absolute;
            top: 0;
            left: 97mm;
            width: 97mm;
            height: 131.5mm;
            text-align: center;
        }
        .front-half-table {
            width: 97mm;
            height: 131.5mm;
            border-collapse: collapse;
        }
        .front-half-cell {
            text-align: center;
            vertical-align: middle;
            padding: 5mm;
        }
        .front-half-right-top {
            height: 14mm;
            text-align: center;
            vertical-align: top;
            padding: 5mm 5mm 0 5mm;
        }
        .front-half-right-mid {
            height: 99.5mm;
            text-align: center;
            vertical-align: middle;
            padding: 0 5mm;
        }
        .front-half-right-bot {
            height: 18mm;
            text-align: center;
            vertical-align: bottom;
            padding: 0 5mm 5mm 5mm;
        }
        .cover-col-left {
            border-right: 1.5px solid #c99a49;
        }
        .front-img {
            max-width: 60mm;
            max-height: 82mm;
            margin-bottom: 4mm;
        }
        .logo-img {
            max-width: 30mm;
            max-height: 30mm;
            margin: 5mm auto;
        }

        /* Trang 2: Mặt sau (Chứng điệp Quy y Tam Bảo) - Khổ A5 ngang (1/2 A4) */
        .cert-page {
            position: relative;
            width: 210mm;
            height: 146mm;
            overflow: hidden;
        }
        .cert-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 210mm;
            height: 146mm;
            z-index: 0;
        }
        .cert-content {
            position: absolute;
            top: 29mm;
            left: 25.5mm;
            right: 25.5mm;
            z-index: 1;
        }
        .text-center {
            text-align: center;
        }
        .org-title {
            font-size: 9pt;
            font-weight: bold;
            color: #991b1b;
            line-height: 1.15;
        }
        .temple-title {
            font-size: 12.5pt;
            font-weight: bold;
            color: #b91c1c;
            line-height: 1.15;
        }
        .temple-addr {
            font-size: 7.5pt;
            font-weight: bold;
            color: #111827;
            line-height: 1.15;
        }
        .cert-title {
            font-size: 13pt;
            font-weight: bold;
            color: #991b1b;
            margin: 1mm 0 1.2mm 0;
            line-height: 1.12;
        }
        .refuge-lines {
            padding-left: 26mm;
            padding-right: 15mm;
            margin-bottom: 1.5mm;
            font-size: 7.5pt;
            line-height: 1.2;
        }
        .refuge-label {
            font-weight: bold;
            color: #991b1b;
        }
        table.fields {
            width: 100%;
            border-collapse: collapse;
            margin: 0.4mm 0;
        }
        table.fields td {
            font-size: 8.2pt;
            padding: 0.4mm 1px;
            vertical-align: bottom;
            line-height: 1.15;
        }
        .f-label {
            font-weight: bold;
            color: #991b1b;
            white-space: nowrap;
        }
        .f-val {
            border-bottom: 1px dotted #111827;
            font-weight: bold;
            color: #111827;
            padding-left: 3px;
        }
        table.rules-cols {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.2mm;
        }
        table.rules-cols td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 0 2mm;
        }
        .rules-heading {
            font-size: 8pt;
            font-weight: bold;
            color: #991b1b;
            margin-bottom: 0.5mm;
        }
        .rules-item {
            font-size: 6.5pt;
            font-weight: bold;
            color: #111827;
            line-height: 1.18;
        }
        .vow-banner {
            text-align: center;
            font-size: 7.2pt;
            font-weight: bold;
            color: #b91c1c;
            margin: 1.5mm 0 1mm 0;
            line-height: 1.15;
        }
        table.footer-row {
            width: 100%;
            border-collapse: collapse;
        }
        table.footer-row td {
            vertical-align: top;
            text-align: center;
        }
        .poem {
            font-size: 6.8pt;
            font-weight: bold;
            color: #111827;
            line-height: 1.2;
        }
        .master-title {
            font-size: 8.2pt;
            font-weight: bold;
            color: #111827;
        }
        .master-name {
            font-size: 8pt;
            font-weight: bold;
            color: #111827;
            margin-top: 4mm;
        }
    </style>
</head>
<body>
    {{-- Mặt trước (Bìa ngoài) --}}
    <div class="front-page">
        <div class="front-frame-outer">
            <div class="front-frame-inner">
                <div class="front-divider"></div>
                <div class="front-half-left">
                    <table class="front-half-table">
                        <tr>
                            <td class="front-half-cell">
                                @if(!empty($quanAmImageSrc))
                                    <img src="{{ $quanAmImageSrc }}" alt="Quan Thế Âm Bồ Tát" class="front-img" />
                                @endif
                                <div style="font-size: 9.5pt; font-weight: bold; color: #991b1b; margin-top: 2mm;">
                                    NAM MÔ QUAN THẾ ÂM BỒ TÁT
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="front-half-right">
                    <table class="front-half-table">
                        <tr>
                            <td class="front-half-right-top">
                                <div style="font-size: 9.5pt; font-weight: bold; color: #991b1b;">
                                    GIÁO HỘI PHẬT GIÁO VIỆT NAM
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="front-half-right-mid">
                                <div style="font-size: 16pt; font-weight: bold; color: #b91c1c; margin-bottom: 4mm;">
                                    {{ $templeName }}
                                </div>
                                @if(!empty($templeLogoSrc))
                                    <img src="{{ $templeLogoSrc }}" alt="{{ $templeName }}" class="logo-img" style="margin: 0 auto;" />
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="front-half-right-bot">
                                <div style="font-size: 8.5pt; font-weight: bold; color: #111827;">
                                    {{ $templeAddress }}
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Mặt sau (Chứng Điệp Quy Y Tam Bảo) - Khổ A5 ngang (1/2 A4) --}}
    <div class="cert-page page-break">
        @if(!empty($refugeCardBgSrc))
            <img src="{{ $refugeCardBgSrc }}" alt="Background" class="cert-bg" />
        @endif
        <div class="cert-content">
            <div class="text-center">
                <div class="org-title">GIÁO HỘI PHẬT GIÁO VIỆT NAM</div>
                <div class="temple-title">{{ $templeName }}</div>
                <div class="temple-addr">{{ $templeAddress }}</div>
                <div class="cert-title">CHỨNG ĐIỆP QUY Y TAM BẢO</div>
            </div>

            <div class="refuge-lines">
                <div><span class="refuge-label">1. QUY Y PHẬT:</span> Đệ tử nguyện trọn đời tôn thờ Bậc Chánh Giác.</div>
                <div><span class="refuge-label">2. QUY Y PHÁP:</span> Đệ tử nguyện trọn đời tôn thờ lời Phật dạy.</div>
                <div><span class="refuge-label">3. QUY Y TĂNG:</span> Đệ tử nguyện trọn đời tôn thờ những vị xuất gia tu hành chân chính.</div>
            </div>

            <table class="fields">
                <tr>
                    <td class="f-label" style="width: 1%;">Đệ tử:</td>
                    <td class="f-val" style="width: 38%;">{{ $fullName }}</td>
                    <td class="f-label" style="width: 1%; padding-left: 5px;">Pháp danh:</td>
                    <td class="f-val" style="width: 26%;">{{ $dharmaName }}</td>
                    <td class="f-label" style="width: 1%; padding-left: 5px;">Sinh năm:</td>
                    <td class="f-val" style="width: 12%;">{{ $birthYear }}</td>
                </tr>
            </table>
            <table class="fields">
                <tr>
                    <td class="f-label" style="width: 1%;">Địa chỉ:</td>
                    <td class="f-val" style="width: 68%;">{{ $fullAddress }}</td>
                    <td class="f-label" style="width: 1%; padding-left: 6px;">Ngày quy y:</td>
                    <td class="f-val" style="width: 30%;">{{ $refugeDate }}</td>
                </tr>
            </table>

            <table class="rules-cols">
                <tr>
                    <td>
                        <div class="rules-heading">NĂM GIỚI CẤM</div>
                        <div class="rules-item">1. Không sát nhân, hại vật. &nbsp; 2. Không gian tham trộm cướp.</div>
                        <div class="rules-item">3. Không tà dâm. &nbsp; 4. Không nói dối.</div>
                        <div class="rules-item">5. Không dùng chất gây say, nghiện</div>
                    </td>
                    <td>
                        <div class="rules-heading">BẢY ĐIỀU NGUYỆN</div>
                        <div class="rules-item">1. Cố gắng tập ăn chay. &nbsp; 2. Siêng năng học hỏi giáo pháp.</div>
                        <div class="rules-item">3. Thường xuyên tọa thiền, lễ phật. &nbsp; 4. Nỗ lực làm việc thiện.</div>
                        <div class="rules-item">5. Nguyện Phật hóa gia đình. &nbsp; 6. Nguyện giúp mọi người hiểu Phật pháp.</div>
                        <div class="rules-item">7. Nguyện suốt đời giữ đạo.</div>
                    </td>
                </tr>
            </table>

            <div class="vow-banner">
                XIN NGUYỆN TRỌN ĐỜI QUY Y TAM BẢO, THỌ TRÌ NĂM GIỚI CẤM VÀ BẢY ĐIỀU NGUYỆN
            </div>

            <table class="footer-row">
                <tr>
                    <td style="width: 65%;">
                        <div class="poem">
                            Cúi xin mười phương Phật, chư Bồ tát, Thánh hiền.<br/>
                            Đem chánh pháp thiêng liêng, sáng soi nghìn thế giới.<br/>
                            Cho chúng con mãi mãi, dù sinh về nơi đâu.<br/>
                            Đều gặp Pháp nhiệm màu, để nương theo tu tập.
                        </div>
                    </td>
                    <td style="width: 35%;">
                        <div class="master-title">Bổn sư truyền giới</div>
                        <div class="master-name">{{ $refugeMaster }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
