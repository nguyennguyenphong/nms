import type {
    Donation,
    DonationFormData,
} from '@/features/admin/donation/types';

export function getDonationFormData(
    item?: Donation,
    defaultFundId = '',
): DonationFormData {
    return {
        fund_id: item?.fund_id ? String(item.fund_id) : defaultFundId,
        buddhist_id: item?.buddhist_id ? String(item.buddhist_id) : '',
        donor_name: item?.donor_name ?? '',
        donor_phone: item?.donor_phone ?? '',
        donor_email: item?.donor_email ?? '',
        is_anonymous: Boolean(item?.is_anonymous ?? false),
        amount: item?.amount !== undefined && item?.amount !== null ? String(item.amount) : '',
        currency: item?.currency ?? 'VND',
        payment_method: item?.payment_method ?? 'cash',
        payment_reference: item?.payment_reference ?? '',
        dedication_note: item?.dedication_note ?? '',
        related_event_id: item?.related_event_id ? String(item.related_event_id) : '',
        charity_activity_id: item?.charity_activity_id ? String(item.charity_activity_id) : '',
        status: item?.status ?? 'pending',
        receipt_issued: Boolean(item?.receipt_issued ?? false),
        receipt_url: item?.receipt_url ?? '',
        ...(item ? { version: item.version } : {}),
    };
}

export function serializeDonationFormData(
    data: DonationFormData,
): Record<string, unknown> {
    const isNonMonetary =
        data.payment_method === 'in_kind' || data.payment_method === 'other';

    return {
        fund_id: data.fund_id ? Number(data.fund_id) : null,
        buddhist_id: data.buddhist_id ? Number(data.buddhist_id) : null,
        donor_name: data.donor_name.trim(),
        donor_phone: data.donor_phone.trim() || null,
        donor_email: data.donor_email.trim() || null,
        is_anonymous: Boolean(data.is_anonymous),
        amount:
            data.amount === ''
                ? isNonMonetary
                    ? 0
                    : null
                : Number(data.amount),
        currency: data.currency || 'VND',
        payment_method: data.payment_method || 'cash',
        payment_reference: data.payment_reference.trim() || null,
        dedication_note: data.dedication_note.trim() || null,
        related_event_id: data.related_event_id ? Number(data.related_event_id) : null,
        charity_activity_id: data.charity_activity_id ? Number(data.charity_activity_id) : null,
        status: data.status || 'pending',
        receipt_issued: Boolean(data.receipt_issued),
        receipt_url: data.receipt_url.trim() || null,
        ...(data.version !== undefined ? { version: data.version } : {}),
    };
}
