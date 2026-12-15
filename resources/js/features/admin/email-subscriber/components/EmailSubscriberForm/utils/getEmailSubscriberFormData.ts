import type { EmailSubscriberFormData } from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import type { EmailSubscriberItem } from '@/features/admin/email-subscriber/types';

export function getEmailSubscriberFormData(
    item?: EmailSubscriberItem | null,
): EmailSubscriberFormData {
    return {
        email: item?.email ?? '',
        name: item?.name ?? '',
        phone: item?.phone ?? '',
        buddhist_id: item?.buddhist_id ? String(item.buddhist_id) : '',
        user_id: item?.user_id ? String(item.user_id) : '',
        subscription_type: (item?.subscription_type || 'all')
            .split(',')
            .map((value) => value.trim())
            .filter(Boolean),
        frequency: item?.frequency ?? 'weekly',
        status: item?.status ?? 'active',
    };
}

export function serializeEmailSubscriberFormData(
    data: EmailSubscriberFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        email: data.email,
        name: data.name || null,
        phone: data.phone || null,
        buddhist_id: data.buddhist_id ? Number(data.buddhist_id) : null,
        user_id: data.user_id ? Number(data.user_id) : null,
        subscription_type: data.subscription_type.length > 0 ? data.subscription_type : ['all'],
        frequency: data.frequency,
        status: data.status,
    };

    if (isUpdate) {
        payload._method = 'put';
    }

    return payload;
}
