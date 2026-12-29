import type { AdminTranslations } from '@/shared/types/admin-translations';

export type SupportedLocale = 'vi' | 'en' | 'zh';

export interface LocaleOption {
    value: SupportedLocale;
    label: string;
}

export type AdminNavigationIcon =
    | 'abbot'
    | 'activity'
    | 'announcement'
    | 'award'
    | 'bell'
    | 'book'
    | 'building'
    | 'calendar'
    | 'calendarEvent'
    | 'cash'
    | 'certificate'
    | 'check'
    | 'clipboardList'
    | 'clock'
    | 'dashboard'
    | 'database'
    | 'download'
    | 'file'
    | 'fileCheck'
    | 'fileSpreadsheet'
    | 'folder'
    | 'heart'
    | 'help'
    | 'history'
    | 'key'
    | 'layout'
    | 'list'
    | 'lock'
    | 'lockCheck'
    | 'mail'
    | 'media'
    | 'menu'
    | 'menu2'
    | 'messageDots'
    | 'news'
    | 'photo'
    | 'plus'
    | 'pray'
    | 'retreat'
    | 'settings'
    | 'shield'
    | 'shieldCheck'
    | 'sparkles'
    | 'tag'
    | 'user'
    | 'userCheck'
    | 'userShield'
    | 'users'
    | 'usersGroup'
    | 'volume';

export interface AdminNavigationLink {
    label: string;
    href: string;
    icon: AdminNavigationIcon;
    active: boolean;
    inertia: boolean;
}

export interface AdminNavigationMenu {
    label: string;
    icon: AdminNavigationIcon;
    active: boolean;
    children: AdminNavigationLink[];
}

export type AdminNavigationItem = AdminNavigationLink | AdminNavigationMenu;

export interface AdminNavigationGroup {
    label: string;
    items: AdminNavigationItem[];
}

export interface AdminMediaConfig {
    imageMaxFiles: number;
    imageMaxSizeKb: number;
    documentMaxFiles: number;
    documentMaxSizeKb: number;
    videoMaxFiles: number;
    videoMaxSizeKb: number;
    audioMaxFiles: number;
    audioMaxSizeKb: number;
}

export interface TurnstileConfig {
    enabled: boolean;
    siteKey: string | null;
}

export interface AdminModuleAbilities {
    resource: string | null;
    routeAction: 'create' | 'read' | 'update' | 'delete' | string | null;
    isListing?: boolean;
    canCreate: boolean;
    canRead: boolean;
    canUpdate: boolean;
    canDelete: boolean;
}

export interface AdminSharedProps extends Record<string, unknown> {
    locale: SupportedLocale;
    localeOptions: LocaleOption[];
    translations: {
        admin: AdminTranslations;
    };
    mediaConfig?: AdminMediaConfig;
    turnstile?: TurnstileConfig;
    admin: {
        user: {
            username: string;
            email: string;
            user_avatar?: string | null;
            is_superadmin?: boolean;
            roles?: string[];
            permissions?: string[];
        } | null;
        abilities?: AdminModuleAbilities;
        templeInfo?: {
            name: string | null;
            slogan: string | null;
            logo: string | null;
        } | null;
        navigation: AdminNavigationGroup[];
        routes: {
            dashboard: string;
            news: string;
            newsCreate: string;
            events: string;
            retreats: string;
            logout: string;
            authLogin: string;
            authLoginPost: string;
            authForgotPassword: string;
            authForgotPasswordPost: string;
            authVerifyOtp: string;
            authVerifyOtpPost: string;
            authConfirmPassword: string;
            authConfirmPasswordPost: string;
            authResendOtp: string;
            localeSwitch: string;
            settings: string;
            appearance: string;
            security: string;
        };
    };
    flash: {
        type: 'success' | 'error' | 'danger' | 'info' | 'warning' | null;
        message: string | null;
    };
}
