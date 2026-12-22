import type { TempleRefugeRegistrationFormValues } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import type { TempleRefugeRegistrationItem } from '@/features/admin/temple-refuge-registrations/types';

export function getTempleRefugeRegistrationFormData(
    item?: TempleRefugeRegistrationItem,
): TempleRefugeRegistrationFormValues {
    return {
        slug: item?.slug ?? '',
        period_id: item?.period_id ?? '',
        buddhist_id: item?.buddhist_id ?? '',
        full_name: item?.full_name ?? '',
        gender: item?.gender ?? 'male',
        date_of_birth: item?.date_of_birth ?? '',
        phone: item?.phone ?? '',
        email: item?.email ?? '',
        address: item?.address ?? '',
        desired_dharma_name: item?.desired_dharma_name ?? '',
        assigned_dharma_name: item?.assigned_dharma_name ?? '',
        refuge_master: item?.refuge_master ?? '',
        certificate_number: item?.certificate_number ?? '',
        ceremony_date: item?.ceremony_date ?? '',
        status: item?.status ?? 'pending',
        note: item?.note ?? '',
    };
}
