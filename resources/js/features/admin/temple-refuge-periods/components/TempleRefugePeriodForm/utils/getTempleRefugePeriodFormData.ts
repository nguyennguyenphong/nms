import type { TempleRefugePeriodFormValues } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';

export function getTempleRefugePeriodFormData(
    item?: TempleRefugePeriodRecord,
): TempleRefugePeriodFormValues {
    return {
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        ceremony_date: item?.ceremony_date ?? '',
        registration_start_at: item?.registration_start_at ?? '',
        registration_end_at: item?.registration_end_at ?? '',
        max_participants: item?.max_participants ?? '',
        refuge_master: item?.refuge_master ?? '',
        location: item?.location ?? '',
        description: item?.description ?? '',
        is_open: item ? Boolean(item.is_open) : false,
        is_active: item ? Boolean(item.is_active) : true,
    };
}
