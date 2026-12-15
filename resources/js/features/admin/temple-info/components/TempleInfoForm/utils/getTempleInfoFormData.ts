import type { TempleInfoFormData } from '@/features/admin/temple-info/components/TempleInfoForm/types';
import type { TempleInfoItem } from '@/features/admin/temple-info/types';

function formatTimeInput(value: string | null | undefined): string {
    if (!value) {
        return '';
    }

    return value.slice(0, 5);
}

function formatFoundingYearInput(year: number | null | undefined): string {
    if (!year) {
        return '';
    }

    return `${String(year).padStart(4, '0')}-01-01`;
}

function parseFoundingYearOutput(value: string): number | null {
    if (!value) {
        return null;
    }

    const parsed = Number.parseInt(value.slice(0, 4), 10);

    return Number.isNaN(parsed) ? null : parsed;
}

export function getTempleInfoFormData(item?: TempleInfoItem | null): TempleInfoFormData {
    return {
        name: item?.name ?? '',
        address: item?.address ?? '',
        founding_year: formatFoundingYearInput(item?.founding_year),
        slogan: item?.slogan ?? '',
        open_hours: formatTimeInput(item?.open_hours),
        close_hours: formatTimeInput(item?.close_hours),
        description: item?.description ?? '',
        history: item?.history ?? '',
        phone: item?.phone ?? '',
        email: item?.email ?? '',
        contact_person: item?.contact_person ?? '',
        facebook_url: item?.facebook_url ?? '',
        youtube_url: item?.youtube_url ?? '',
        tiktok_url: item?.tiktok_url ?? '',
        zalo_url: item?.zalo_url ?? '',
        logo: item?.logo ?? null,
        remove_logo: false,
        map_embedded: item?.map_embedded ?? '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.5355964225587!2d105.18647127530568!3d9.014807889210685!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31a15044de510473%3A0x43d77db0e45ef4de!2zQ2jDuWEgTG9uZyBLaMOhbmg!5e0!3m2!1svi!2s!4v1797316062240!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>',
        map_latitude: item?.map_latitude ?? 9.015035709845924,
        map_longitude: item?.map_longitude ?? 105.18906765351588,
        future_direction_title: item?.future_direction_title ?? '',
        orientation_slogan: item?.orientation_slogan ?? '',
        orientation_content: item?.orientation_content ?? '',
        bank_account_name: item?.bank_account_name ?? '',
        bank_account_number: item?.bank_account_number ?? '',
        bank_name: item?.bank_name ?? '',
        tax_code: item?.tax_code ?? '',
        version: item?.version ?? 1,
    };
}

export function serializeTempleInfoFormData(
    data: TempleInfoFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        name: data.name,
        address: data.address,
        founding_year: parseFoundingYearOutput(data.founding_year),
        slogan: data.slogan,
        open_hours: data.open_hours,
        close_hours: data.close_hours,
        description: data.description,
        history: data.history,
        phone: data.phone,
        email: data.email,
        contact_person: data.contact_person,
        facebook_url: data.facebook_url || null,
        youtube_url: data.youtube_url || null,
        tiktok_url: data.tiktok_url || null,
        zalo_url: data.zalo_url || null,
        logo: data.logo instanceof File ? data.logo : null,
        remove_logo: data.remove_logo ? 1 : 0,
        map_embedded: data.map_embedded,
        map_latitude: data.map_latitude === '' ? null : data.map_latitude,
        map_longitude: data.map_longitude === '' ? null : data.map_longitude,
        future_direction_title: data.future_direction_title,
        orientation_slogan: data.orientation_slogan,
        orientation_content: data.orientation_content,
        bank_account_name: data.bank_account_name,
        bank_account_number: data.bank_account_number,
        bank_name: data.bank_name,
        tax_code: data.tax_code,
    };

    if (isUpdate) {
        payload._method = 'put';
        payload.version = data.version;
    }

    return payload;
}
