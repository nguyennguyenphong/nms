import type { AdminTranslations } from '@/shared/types/admin-translations';

export type SupportedLocale = 'vi' | 'en' | 'zh';

export interface LocaleOption {
    value: SupportedLocale;
    label: string;
}

export interface AdminSharedProps extends Record<string, unknown> {
    locale: SupportedLocale;
    localeOptions: LocaleOption[];
    translations: {
        admin: AdminTranslations;
    };
    admin: {
        user: {
            username: string;
            email: string;
        } | null;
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
        toast: {
            type: string;
            message: string;
        } | null;
    };
}
