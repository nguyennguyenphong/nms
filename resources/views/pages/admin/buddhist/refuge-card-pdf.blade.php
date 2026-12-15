@php
    $templeName = mb_strtoupper(trim((string) ($templeInfo?->name ?? '')) ?: 'CHÙA LONG KHÁNH', 'UTF-8');
    $templeAddress = trim((string) ($templeInfo?->address ?? '')) ?: 'Tự viện Long Khánh';
    $abbotName = trim((string) ($templeInfo?->contact_person ?? ''));

    $fullName = $item->getFullName();
    $dharmaName = $item->getDharmaName() ?: 'Đang cập nhật';
    $dateOfBirth = $item->getDateOfBirth()?->format('d/m/Y') ?: '—';
    $refugeDate = $item->getRefugeDate()?->format('d/m/Y') ?: '—';
    $refugeMaster = $item->getRefugeMaster() ?: ($abbotName ?: '—');
    $certificateNumber = $item->getRefugeCertificateNumber() ?: ('QY-' . str_pad((string) $item->getId(), 5, '0', STR_PAD_LEFT));
    $addressParts = array_filter([
        $item->getAddress(),
        $item->getWard(),
        $item->getCity(),
    ]);
    $fullAddress = ! empty($addressParts) ? implode(', ', $addressParts) : '—';
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Thẻ Quy Y Tam Bảo - {{ $fullName }}</title>
    <style>
        @page {
            margin: 18px;
        }
        body {
            font-family: 'DejaVu Serif', 'Times New Roman', serif;
            color: #2b1d0e;
            margin: 0;
            padding: 0;
            background: #fffdf7;
        }
        .card {
            border: 3px solid #8c5a17;
            padding: 20px 28px;
            background-color: #fffcf3;
        }
        .inner-border {
            border: 1px solid #c99a49;
            padding: 18px 24px;
        }
        .header {
            text-align: center;
            margin-bottom: 14px;
        }
        .motto {
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #7c4d12;
            margin-bottom: 4px;
        }
        .temple-name {
            font-size: 18px;
            font-weight: bold;
            color: #7a2614;
            margin: 0 0 4px 0;
        }
        .temple-address {
            font-size: 11px;
            color: #5a4632;
            margin: 0;
        }
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #8b200c;
            letter-spacing: 1.5px;
            margin: 14px 0 4px 0;
            text-transform: uppercase;
        }
        .subtitle {
            text-align: center;
            font-size: 12px;
            font-style: italic;
            color: #5a4632;
            margin-bottom: 16px;
        }
        table.info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.info td {
            padding: 6px 4px;
            font-size: 13px;
            vertical-align: top;
            border-bottom: 1px dotted #d9c39a;
        }
        table.info td.label {
            width: 34%;
            font-weight: bold;
            color: #593a16;
        }
        .vows {
            background: #fbf3df;
            border-left: 3px solid #8c5a17;
            padding: 10px 14px;
            font-size: 11.5px;
            line-height: 1.5;
            margin-bottom: 18px;
        }
        .footer {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .footer td {
            width: 50%;
            vertical-align: top;
            font-size: 12px;
        }
        .signature {
            text-align: center;
        }
        .signature-title {
            font-weight: bold;
            margin-top: 4px;
            margin-bottom: 36px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="inner-border">
            <div class="header">
                <div class="motto">NAM MÔ BỔN SƯ THÍCH CA MÂU NI PHẬT</div>
                <div class="temple-name">{{ $templeName }}</div>
                <p class="temple-address">{{ $templeAddress }}</p>
            </div>

            <div class="title">CHỨNG NHẬN QUY Y TAM BẢO</div>
            <div class="subtitle">Số chứng nhận: {{ $certificateNumber }}</div>

            <table class="info">
                <tr>
                    <td class="label">Họ và tên Phật tử:</td>
                    <td><strong>{{ $fullName }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Pháp danh:</td>
                    <td><strong>{{ $dharmaName }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Ngày sinh:</td>
                    <td>{{ $dateOfBirth }}</td>
                </tr>
                <tr>
                    <td class="label">Địa chỉ thường trú:</td>
                    <td>{{ $fullAddress }}</td>
                </tr>
                <tr>
                    <td class="label">Ngày quy y Tam Bảo:</td>
                    <td><strong>{{ $refugeDate }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Bổn sư truyền quy y:</td>
                    <td>{{ $refugeMaster }}</td>
                </tr>
            </table>

            <div class="vows">
                <strong>Tam Quy &amp; Ngũ Giới:</strong> Quy y Phật, Quy y Pháp, Quy y Tăng. Nguyện giữ gìn năm giới căn bản của người Phật tử tại gia: không sát sinh, không trộm cắp, không tà hạnh, không nói dối, không sử dụng chất say nghiện.
            </div>

            <table class="footer">
                <tr>
                    <td>
                        <div>Ngày cấp thẻ: {{ now()->format('d/m/Y') }}</div>
                        <div style="font-size: 11px; color: #6e563b; margin-top: 4px;">
                            Thẻ có giá trị xác nhận đệ tử Tam Bảo tại tự viện.
                        </div>
                    </td>
                    <td class="signature">
                        <div>Bổn sư chứng minh</div>
                        <div class="signature-title">{{ $refugeMaster }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
