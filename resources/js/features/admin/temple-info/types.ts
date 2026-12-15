export interface TempleInfoItem {
    id: number;
    name: string;
    address: string;
    founding_year: number | null;
    description: string | null;
    history: string | null;
    open_hours: string | null;
    close_hours: string | null;
    phone: string | null;
    email: string | null;
    logo: string | null;
    slogan: string;
    contact_person: string | null;
    facebook_url: string | null;
    youtube_url: string | null;
    tiktok_url: string | null;
    zalo_url: string | null;
    map_embedded: string | null;
    map_longitude: number | null;
    map_latitude: number | null;
    future_direction_title: string | null;
    orientation_content: string | null;
    orientation_slogan: string | null;
    bank_account_name: string | null;
    bank_account_number: string | null;
    bank_name: string | null;
    tax_code: string | null;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
}

export interface TempleInfoUrls {
    index: string;
    store: string;
    update: string | null;
}

export interface TempleInfoPageProps {
    item: TempleInfoItem | null;
    urls: TempleInfoUrls;
}
