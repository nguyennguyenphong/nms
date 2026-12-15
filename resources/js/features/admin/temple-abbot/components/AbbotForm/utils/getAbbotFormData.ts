import type { AbbotFormData } from '@/features/admin/temple-abbot/components/AbbotForm/types';
import type { TempleAbbotItem } from '@/features/admin/temple-abbot/types';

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

export function getAbbotFormData(item?: TempleAbbotItem | null): AbbotFormData {
    return {
        dharma_name: item?.dharma_name ?? '',
        full_name: item?.full_name ?? '',
        han_nom_name: item?.han_nom_name ?? '',
        monastic_id: item?.monastic_id ? String(item.monastic_id) : '',
        home_town: item?.home_town ?? '',
        education: item?.education ?? '',
        date_of_birth: formatYearInput(item?.date_of_birth),
        ordination_year: formatYearInput(item?.ordination_year),
        date_of_death: formatYearInput(item?.date_of_death),
        tenure: item?.tenure ?? '',
        tenure_start_year: formatYearInput(item?.tenure_start_year),
        tenure_end_year: formatYearInput(item?.tenure_end_year),
        lineage_sect: item?.lineage_sect ?? '',
        teacher_name: item?.teacher_name ?? '',
        avatar: item?.avatar_abbot ?? item?.avatar ?? null,
        remove_avatar: false,
        achievements: item?.achievements ?? '',
        note: item?.note ?? '',
        display_order: item?.display_order ?? 1,
        is_current: item?.is_current ?? false,
        is_published: item?.is_published ?? true,
        status: item?.status ?? true,
        version: item?.version ?? 1,
    };
}

export function serializeAbbotFormData(
    data: AbbotFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        dharma_name: data.dharma_name,
        full_name: data.full_name,
        han_nom_name: data.han_nom_name || null,
        monastic_id: data.monastic_id ? Number(data.monastic_id) : null,
        home_town: data.home_town || null,
        education: data.education || null,
        date_of_birth: parseYearOutput(data.date_of_birth),
        ordination_year: parseYearOutput(data.ordination_year),
        date_of_death: parseYearOutput(data.date_of_death),
        tenure: data.tenure,
        tenure_start_year: parseYearOutput(data.tenure_start_year),
        tenure_end_year: parseYearOutput(data.tenure_end_year),
        lineage_sect: data.lineage_sect || null,
        teacher_name: data.teacher_name || null,
        avatar:
            data.avatar instanceof File
                ? data.avatar
                : typeof data.avatar === 'string' && data.avatar.trim() !== '' && !data.remove_avatar
                  ? data.avatar
                  : null,
        remove_avatar: data.remove_avatar ? 1 : 0,
        achievements: data.achievements || null,
        note: data.note || null,
        display_order: data.display_order === '' ? null : data.display_order,
        is_current: data.is_current ? 1 : 0,
        is_published: data.is_published ? 1 : 0,
        status: data.status ? 1 : 0,
    };

    if (isUpdate) {
        payload._method = 'put';
        payload.version = data.version;
    }

    return payload;
}
