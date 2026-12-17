import type { Donation, DonationTempleInfo } from '@/features/admin/donation/types';
import { formatSystemNumber } from '@/shared/utils/systemFormat';

export function toVietnameseWords(amount: number): string {
    const rounded = Math.round(amount);
    if (rounded <= 0) {
        return 'Không đồng';
    }

    const digits = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
    const units = ['', 'nghìn', 'triệu', 'tỷ', 'nghìn tỷ', 'triệu tỷ'];

    const readTriple = (num: number, readZeroHundred: boolean): string => {
        const hundred = Math.floor(num / 100);
        const ten = Math.floor((num % 100) / 10);
        const unit = num % 10;
        const parts: string[] = [];

        if (hundred > 0 || readZeroHundred) {
            parts.push(`${digits[hundred]} trăm`);
        }

        if (ten > 1) {
            parts.push(`${digits[ten]} mươi`);
            if (unit === 1) {
                parts.push('mốt');
            } else if (unit === 5) {
                parts.push('lăm');
            } else if (unit > 0) {
                parts.push(digits[unit] ?? '');
            }
        } else if (ten === 1) {
            parts.push('mười');
            if (unit === 5) {
                parts.push('lăm');
            } else if (unit > 0) {
                parts.push(digits[unit] ?? '');
            }
        } else if (unit > 0) {
            if (hundred > 0 || readZeroHundred) {
                parts.push('lẻ');
            }
            parts.push(digits[unit] ?? '');
        }

        return parts.join(' ');
    };

    const groups: number[] = [];
    let temp = rounded;
    while (temp > 0) {
        groups.push(temp % 1000);
        temp = Math.floor(temp / 1000);
    }

    const words: string[] = [];
    for (let i = groups.length - 1; i >= 0; i--) {
        const groupVal = groups[i] ?? 0;
        if (groupVal === 0) {
            continue;
        }
        const hasHigher = i < groups.length - 1;
        const text = readTriple(groupVal, hasHigher);
        words.push(units[i] ? `${text} ${units[i]}` : text);
    }

    const result = `${words.join(' ').trim()} đồng`;
    return result.charAt(0).toUpperCase() + result.slice(1);
}

export function parseDateParts(rawDate: string | null | undefined): {
    day: string;
    month: string;
    year: string;
} {
    if (rawDate) {
        const ddmmyyyy = rawDate.match(/^(\d{2})-(\d{2})-(\d{4})/);
        if (ddmmyyyy) {
            return {
                day: ddmmyyyy[1] ?? '',
                month: ddmmyyyy[2] ?? '',
                year: ddmmyyyy[3] ?? '',
            };
        }
        const parsed = new Date(rawDate);
        if (!Number.isNaN(parsed.getTime())) {
            return {
                day: String(parsed.getDate()).padStart(2, '0'),
                month: String(parsed.getMonth() + 1).padStart(2, '0'),
                year: String(parsed.getFullYear()),
            };
        }
    }

    const now = new Date();
    return {
        day: String(now.getDate()).padStart(2, '0'),
        month: String(now.getMonth() + 1).padStart(2, '0'),
        year: String(now.getFullYear()),
    };
}

export interface CertificateDisplayData {
    templeName: string;
    templeTitleName: string;
    templeAddress: string;
    abbotName: string;
    donorDisplay: string;
    contactDisplay: string;
    purposeDisplay: string;
    isMonetary: boolean;
    amountDisplay: string;
    amountInWords: string;
    day: string;
    month: string;
    year: string;
}

export function buildCertificateDisplayData(
    item: Donation,
    templeInfo: DonationTempleInfo | null | undefined,
    locale: string,
    inKindLabel: string,
): CertificateDisplayData {
    const templeTitleName = templeInfo?.name?.trim() || 'Chùa Long Khánh';
    const templeName = templeTitleName.toUpperCase();
    const templeAddress = templeInfo?.address?.trim() || 'Địa chỉ nơi thờ tự đang được cập nhật';
    const abbotName = templeInfo?.contact_person || '';

    const donorDisplay = item.is_anonymous
        ? 'Phật tử ẩn danh'
        : `${item.donor_name}${item.buddhist_phap_danh ? ` (Pháp danh: ${item.buddhist_phap_danh})` : ''}`;

    const contactDisplay = [item.donor_phone, item.donor_email].filter(Boolean).join(' - ');

    const purposeParts = [
        item.fund_name,
        item.event_title ? `Sự kiện: ${item.event_title}` : null,
        item.charity_activity_title ? `Hoạt động: ${item.charity_activity_title}` : null,
    ].filter(Boolean);
    const purposeDisplay =
        purposeParts.length > 0 ? purposeParts.join(' — ') : 'Xây dựng tôn tạo nhà chùa';

    const isMonetary = item.amount > 0;
    const amountDisplay = isMonetary
        ? `${formatSystemNumber(item.amount, undefined, undefined, locale)} ${item.currency || 'VND'}`
        : item.payment_reference || inKindLabel;

    const amountInWords = isMonetary
        ? toVietnameseWords(item.amount)
        : '';

    const { day, month, year } = parseDateParts(item.confirmed_at || item.created_at);

    return {
        templeName,
        templeTitleName,
        templeAddress,
        abbotName,
        donorDisplay,
        contactDisplay,
        purposeDisplay,
        isMonetary,
        amountDisplay,
        amountInWords,
        day,
        month,
        year,
    };
}
