import type { BuddhistFormData } from '@/features/admin/buddhist/components/BuddhistForm/types';
import type { BuddhistItem } from '@/features/admin/buddhist/types';

export function getBuddhistFormData(item?: BuddhistItem | null): BuddhistFormData {
    return {
        user_id: item?.user_id ? String(item.user_id) : '',
        dharma_name: item?.dharma_name ?? '',
        full_name: item?.full_name ?? '',
        date_of_birth: item?.date_of_birth ?? '',
        gender: item?.gender ?? '',
        address: item?.address ?? '',
        city: item?.city ?? '',
        ward: item?.ward ?? '',
        has_taken_refuge: item?.has_taken_refuge ?? false,
        refuge_date: item?.refuge_date ?? '',
        refuge_master: item?.refuge_master ?? '',
        refuge_certificate_number: item?.refuge_certificate_number ?? '',
        occupation: item?.occupation ?? '',
        education_level: item?.education_level ?? '',
        volunteer_skills: item?.volunteer_skills ?? [],
        url_qualification: item?.url_qualification ?? '',
        member_status: item?.member_status ?? true,
    };
}

export function serializeBuddhistFormData(
    data: BuddhistFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        user_id: data.user_id ? Number(data.user_id) : null,
        dharma_name: data.dharma_name || null,
        full_name: data.full_name,
        date_of_birth: data.date_of_birth || null,
        gender: data.gender || null,
        address: data.address || null,
        city: data.city || null,
        ward: data.ward || null,
        has_taken_refuge: data.has_taken_refuge ? 1 : 0,
        refuge_date: data.refuge_date || null,
        refuge_master: data.refuge_master || null,
        refuge_certificate_number: data.refuge_certificate_number || null,
        occupation: data.occupation || null,
        education_level: data.education_level || null,
        volunteer_skills: data.volunteer_skills,
        url_qualification: data.url_qualification || null,
        member_status: data.member_status ? 1 : 0,
    };

    if (isUpdate) {
        payload._method = 'put';
    }

    return payload;
}
