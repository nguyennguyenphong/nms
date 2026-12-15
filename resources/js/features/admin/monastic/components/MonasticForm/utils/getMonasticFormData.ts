import type { MonasticFormData } from '@/features/admin/monastic/components/MonasticForm/types';
import type { MonasticItem } from '@/features/admin/monastic/types';

function formatDateInput(value: string | null | undefined): string {
    if (!value) {
        return '';
    }

    return value.slice(0, 10);
}

function formatYearInput(year: number | null | undefined): string {
    if (!year) {
        return '';
    }

    return `${String(year).padStart(4, '0')}-01-01`;
}

function parseYearOutput(value: string): number | null {
    if (!value) {
        return null;
    }

    const parsed = Number.parseInt(value.slice(0, 4), 10);

    return Number.isNaN(parsed) ? null : parsed;
}

export function getMonasticFormData(item?: MonasticItem | null): MonasticFormData {
    return {
        user_id: item?.user_id ? String(item.user_id) : '',
        dharma_name: item?.dharma_name ?? '',
        full_name: item?.full_name ?? '',
        han_nom_name: item?.han_nom_name ?? '',
        lineage_sect: item?.lineage_sect ?? '',
        teacher_name: item?.teacher_name ?? '',
        gender: item?.gender ?? 'male',
        role_at_temple: item?.role_at_temple ?? '',
        rank_title: item?.rank_title ?? '',
        education_level: item?.education_level ?? '',
        ordination_date: formatDateInput(item?.ordination_date),
        precept_date: formatDateInput(item?.precept_date),
        display_order: item?.display_order ?? 1,
        is_current: item?.is_current ?? true,
        is_published: item?.is_published ?? true,
        is_deceased: item?.is_deceased ?? false,
        date_of_death: formatYearInput(item?.date_of_death),
        avatar: item?.avatar ?? null,
        remove_avatar: false,
        biography: item?.biography ?? '',
        version: item?.version ?? 1,
    };
}

export function serializeMonasticFormData(
    data: MonasticFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        user_id: data.user_id ? Number(data.user_id) : null,
        dharma_name: data.dharma_name,
        full_name: data.full_name || null,
        han_nom_name: data.han_nom_name || null,
        lineage_sect: data.lineage_sect || null,
        teacher_name: data.teacher_name || null,
        gender: data.gender,
        role_at_temple: data.role_at_temple || null,
        rank_title: data.rank_title || null,
        education_level: data.education_level || null,
        ordination_date: data.ordination_date || null,
        precept_date: data.precept_date || null,
        display_order: data.display_order === '' ? 1 : data.display_order,
        is_current: data.is_current ? 1 : 0,
        is_published: data.is_published ? 1 : 0,
        is_deceased: data.is_deceased ? 1 : 0,
        date_of_death: data.is_deceased ? parseYearOutput(data.date_of_death) : null,
        avatar: data.avatar instanceof File ? data.avatar : null,
        remove_avatar: data.remove_avatar ? 1 : 0,
        biography: data.biography || null,
    };

    if (isUpdate) {
        payload._method = 'put';
        payload.version = data.version;
    }

    return payload;
}
