export type SupportedLocale = 'vi' | 'en' | 'zh';

export interface LocaleOption {
    value: SupportedLocale;
    label: string;
}

interface AdminTranslations {
    common: {
        system: string;
        administrator: string;
        footer: string;
    };
    login: {
        title: string;
        description: string;
        email: string;
        email_placeholder: string;
        password: string;
        password_placeholder: string;
        remember: string;
        forgot_password: string;
        submit: string;
    };
    header: {
        open_navigation: string;
        language: string;
        logout: string;
    };
    navigation: {
        workspace: string;
        overview: string;
        content_management: string;
        news: string;
        events: string;
        retreats: string;
        converting: string;
    };
    notifications: {
        success: string;
        default: string;
    };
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
        };
    };
    flash: {
        toast: {
            type: string;
            message: string;
        } | null;
    };
}
