export type ClientRouteKey =
    | 'home'
    | 'introduction'
    | 'news'
    | 'news-detail'
    | 'dharma-voice'
    | 'ritual-retreat'
    | 'monastic'
    | 'gallery'
    | 'donation'
    | 'faq'
    | 'search'
    | 'refuge-registration'
    | 'volunteer-registration'
    | 'account'
    | 'login'
    | 'register'
    | 'forgot-password'
    | 'verify-otp'
    | 'reset-password'
    | 'privacy'
    | 'terms'
    | 'error-404'
    | 'error-403'
    | 'error-500';

export interface ClientNavigationParams {
    slug?: string;
    tab?: string;
    q?: string;
    category?: string;
}

export interface ClientRouteMeta {
    key: ClientRouteKey;
    path: string;
    title: string;
    group: 'main' | 'practice' | 'community' | 'account' | 'auth' | 'legal';
}

export interface ClientAnnouncementItem {
    id: number;
    title: string;
    message: string;
    type: 'info' | 'event' | 'urgent';
    actionLabel?: string;
    routeKey?: ClientRouteKey;
}

export interface ClientHeroItem {
    id: number;
    title: string;
    subtitle: string;
    badge: string;
    imageUrl: string;
    primaryCtaLabel: string;
    primaryRoute: ClientRouteKey;
    secondaryCtaLabel?: string;
    secondaryRoute?: ClientRouteKey;
}

export interface ClientTempleInfo {
    name: string;
    sect: string;
    address: string;
    founding_year: number;
    slogan: string;
    orientation_slogan: string;
    future_direction_title: string;
    orientation_content: string;
    description: string;
    history: string;
    open_hours: string;
    close_hours: string;
    phone: string;
    email: string;
    contact_person: string;
    bank_account_name: string;
    bank_account_number: string;
    bank_name: string;
    facebook_url: string;
    youtube_url: string;
    zalo_url: string;
}

export interface ClientAbbotItem {
    id: number;
    dharma_name: string;
    full_name: string;
    han_nom_name: string;
    rank_title: string;
    tenure: string;
    biography: string;
    message: string;
    avatar: string;
}

export interface ClientTempleRuleItem {
    id: number;
    code: string;
    title: string;
    category: string;
    content: string;
    is_mandatory: boolean;
}

export interface ClientAchievementItem {
    id: number;
    year: string;
    title: string;
    issuer: string;
    description: string;
}

export interface ClientNewsItem {
    id: number;
    category_id: number;
    category_name: string;
    title: string;
    slug: string;
    summary: string;
    content: string;
    author_name: string;
    priority_level: number;
    priority_label: string;
    is_featured: boolean;
    is_breaking: boolean;
    allow_comment: boolean;
    view_count: number;
    share_count: number;
    comment_count: number;
    like_count: number;
    published_at: string;
    thumbnail: string;
    tags: string[];
}

export interface ClientCommentItem {
    id: number;
    author_name: string;
    dharma_name?: string;
    avatar_text: string;
    content: string;
    created_at: string;
    likes: number;
    status: 'approved' | 'pending';
    replies?: ClientCommentItem[];
}

export interface ClientDharmaVoiceItem {
    id: number;
    category_id: number;
    category_name: string;
    monastic_name: string;
    title: string;
    slug: string;
    description: string;
    content: string;
    type: 'video' | 'audio' | 'text';
    type_label: string;
    duration_formatted: string;
    view_count: number;
    is_featured: boolean;
    published_at: string;
    thumbnail: string;
    media_url?: string;
}

export interface ClientScriptureItem {
    id: number;
    category_id: number;
    category_name: string;
    title: string;
    slug: string;
    author: string;
    translator: string;
    summary: string;
    content: string;
    pdf_file_size: string;
    pdf_page_count: number;
    download_count: number;
    view_count: number;
    is_featured: boolean;
    cover_image: string;
}

export interface ClientRetreatItem {
    id: number;
    retreat_category_id: number;
    category_name: string;
    retreat_name: string;
    slug: string;
    description: string;
    content: string;
    start_time_formatted: string;
    end_time_formatted: string;
    location: string;
    max_participants: number;
    current_participants: number;
    fee_amount: number;
    status: 'upcoming' | 'ongoing' | 'completed' | 'full';
    status_label: string;
    thumbnail: string;
}

export interface ClientTempleEventItem {
    id: number;
    event_category_id: number;
    category_name: string;
    title: string;
    slug: string;
    event_type: string;
    description: string;
    start_date_formatted: string;
    end_date_formatted: string;
    location: string;
    contact_person: string;
    contact_phone: string;
    current_participants: number;
    max_participants: number | null;
    requires_registration: boolean;
    is_featured: boolean;
    status: 'upcoming' | 'ongoing' | 'completed';
    status_label: string;
    thumbnail: string;
}

export interface ClientMonasticItem {
    id: number;
    dharma_name: string;
    full_name: string;
    han_nom_name: string;
    lineage_sect: string;
    teacher_name: string;
    gender: 'male' | 'female';
    gender_label: string;
    role_at_temple: string;
    rank_title: string;
    is_current: boolean;
    is_deceased: boolean;
    ordination_date: string;
    precept_date: string;
    education_level: string;
    biography: string;
    avatar: string;
}

export interface ClientGalleryItem {
    id: number;
    category_id: number;
    category_name: string;
    title: string;
    description: string;
    media_type: 'image' | 'video';
    image_url: string;
    taken_at: string;
    photographer: string;
}

export interface ClientDonationFundItem {
    id: number;
    fund_name: string;
    description: string;
    target_amount: number;
    current_amount: number;
    donors_count: number;
    is_active: boolean;
}

export interface ClientCharityActivityItem {
    id: number;
    title: string;
    location: string;
    event_date: string;
    beneficiaries: string;
    budget_amount: number;
    raised_amount: number;
    status: 'ongoing' | 'completed' | 'upcoming';
    status_label: string;
    summary: string;
    thumbnail: string;
}

export interface ClientDonationRecord {
    id: number;
    receipt_code: string;
    donor_name: string;
    dharma_name?: string;
    fund_name: string;
    amount: number;
    payment_method: string;
    payment_method_label: string;
    status: 'confirmed' | 'pending' | 'cancelled';
    status_label: string;
    confirmed_at: string;
    note?: string;
}

export interface ClientFaqItem {
    id: number;
    category: string;
    question: string;
    answer: string;
    is_featured: boolean;
}

export interface ClientBuddhistProfile {
    id: number;
    full_name: string;
    dharma_name: string;
    email: string;
    phone: string;
    date_of_birth: string;
    gender: 'male' | 'female';
    address: string;
    city: string;
    ward: string;
    has_taken_refuge: boolean;
    refuge_date: string;
    refuge_master: string;
    refuge_certificate_number: string;
    occupation: string;
    education_level: string;
    volunteer_skills: string[];
    member_status: boolean;
}

export interface ClientVolunteerAssignmentRecord {
    id: number;
    team_name: string;
    role_title: string;
    event_name: string;
    shift_time: string;
    location: string;
    status: 'assigned' | 'completed' | 'pending';
    status_label: string;
}

export interface ClientUserSessionRecord {
    id: number;
    device: string;
    browser: string;
    ip_address: string;
    last_active: string;
    is_current: boolean;
}

export interface ClientBuddhismPostItem {
    id: number;
    category_name: string;
    title: string;
    slug: string;
    excerpt: string;
    reading_time: string;
    author_name: string;
}

export interface ClientBuddhistGroupItem {
    id: number;
    name: string;
    schedule: string;
    location: string;
    leader_name: string;
    members_count: number;
}

export interface ClientSelectOption {
    value: string;
    label: string;
}

export interface ClientRefugePeriodItem {
    id: number;
    title: string;
    slug: string;
    ceremony_date: string | null;
    ceremony_date_formatted?: string | null;
    registration_start_at: string | null;
    registration_end_at: string | null;
    max_participants: number | null;
    registered_count: number;
    remaining_slots: number | null;
    refuge_master: string | null;
    location: string | null;
    description: string | null;
    is_open: boolean;
    is_active: boolean;
}

export interface ClientVolunteerTeamItem {
    id: number;
    team_name: string;
    slug: string;
    description: string | null;
    leader_id: string | null;
    leader_name: string | null;
    members_count: number;
    active_members_count?: number;
    is_active: boolean;
    is_registration_open?: boolean;
    is_currently_open?: boolean;
    max_members?: number | null;
    remaining_slots?: number | null;
    created_by?: string | null;
    updated_by?: string | null;
    created_at?: string | null;
    updated_at?: string | null;
    urls?: {
        show: string;
        delete: string;
    };
}

export interface ClientMyRetreatRecord {
    id: number;
    code: string;
    retreat_name: string;
    date: string;
    location: string;
    fee_label: string;
    status: string;
    status_label: string;
}

export interface ClientLegalPageData {
    id?: string;
    title?: string;
    slug?: string;
    content?: string | null;
    meta_title?: string | null;
    meta_description?: string | null;
    version?: string | null;
}

