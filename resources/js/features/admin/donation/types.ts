export type DonationColumnAccessor =
    | 'id'
    | 'donor_name'
    | 'amount'
    | 'payment_method'
    | 'status'
    | 'confirmed_at'
    | 'created_at'
    | 'updated_at';

export type DonationSortBy =
    | 'id'
    | 'donorName'
    | 'amount'
    | 'paymentMethod'
    | 'status'
    | 'confirmedAt'
    | 'createdAt'
    | 'updatedAt';

export type DonationSortDirection = 'asc' | 'desc';

export type DonationStatus =
    | 'pending'
    | 'confirmed'
    | 'failed'
    | 'refunded'
    | 'cancelled';

export type DonationPaymentMethod =
    | 'cash'
    | 'bank_transfer'
    | 'momo'
    | 'vnpay'
    | 'zalopay'
    | 'card'
    | 'in_kind'
    | 'other';

export interface DonationFilters {
    search: string | null;
    fundId: number | null;
    status: string | null;
    paymentMethod: string | null;
    charityActivityId: number | null;
    sortBy: DonationSortBy;
    sortDir: DonationSortDirection;
    perPage: number;
}

export interface DonationStats {
    total: number;
    confirmed: number;
    pending: number;
    deleted: number;
    totalConfirmedAmount: number;
}

export interface SelectOption {
    value: string;
    label: string;
}

export interface DonationFundOption {
    id: number;
    fund_name: string;
    is_active: boolean;
}

export interface BuddhistSelectOption extends SelectOption {
    name: string;
    phone: string;
    email: string;
}

export interface DonationFilterOptions {
    funds: SelectOption[];
    statuses: SelectOption[];
    paymentMethods: SelectOption[];
}

export interface Donation {
    id: number;
    fund_id: number;
    fund_name: string | null;
    buddhist_id: number | null;
    buddhist_name: string | null;
    buddhist_phap_danh: string | null;
    donor_name: string;
    donor_phone: string | null;
    donor_email: string | null;
    is_anonymous: boolean;
    amount: number;
    amount_formatted: string;
    currency: string;
    payment_method: string;
    payment_method_label: string;
    payment_reference: string | null;
    dedication_note: string | null;
    related_event_id: number | null;
    event_title: string | null;
    charity_activity_id: number | null;
    charity_activity_title: string | null;
    status: DonationStatus;
    status_label: string;
    status_badge: string;
    confirmed_at: string | null;
    confirmed_by: number | null;
    receipt_issued: boolean;
    receipt_url: string | null;
    version: number;
    created_at: string;
    updated_at: string;
    created_at_formatted: string;
    updated_at_formatted: string;
    created_name: string;
    updated_name: string;
    detail_url: string | null;
    delete_url: string | null;
    delete_confirmation_url: string | null;
    export_pdf_url: string | null;
}

export interface PaginatedData<T> {
    current_page: number;
    data: T[];
    from: number | null;
    last_page: number;
    per_page: number;
    to: number | null;
    total: number;
}

export interface DonationUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
    exportPdf?: string;
    editTemplate?: string;
}

export interface DonationFormData {
    fund_id: string;
    buddhist_id: string;
    donor_name: string;
    donor_phone: string;
    donor_email: string;
    is_anonymous: boolean;
    amount: string;
    currency: string;
    payment_method: string;
    payment_reference: string;
    dedication_note: string;
    related_event_id: string;
    charity_activity_id: string;
    status: string;
    receipt_issued: boolean;
    receipt_url: string;
    version?: number;
}

export interface DonationTempleInfo {
    name: string;
    address?: string;
    phone?: string;
    contact_person?: string;
    logo?: string;
}

export interface DonationPdfAssets {
    quanAmImageUrl?: string | null;
    templeLogoUrl?: string | null;
}

export interface DonationFormProps {
    item?: Donation;
    templeInfo?: DonationTempleInfo | null;
    pdfAssets?: DonationPdfAssets;
    funds: DonationFundOption[];
    buddhists: BuddhistSelectOption[];
    events: SelectOption[];
    charityActivities: SelectOption[];
    statuses: SelectOption[];
    paymentMethods: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
    exportPdfUrl?: string;
}
