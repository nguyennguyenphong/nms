export interface AccountSettingsData {
    username: string;
    email: string;
    phone: string | null;
    user_avatar: string | null;
    last_login_at: string | null;
    last_login_ip: string | null;
}

export interface AccountSettingsUrls {
    dashboard: string;
    security: string;
    update: string;
}

export interface AccountSettingsProps {
    account: AccountSettingsData;
    urls: AccountSettingsUrls;
}

export interface AccountSettingsFormData {
    _method: 'put';
    username: string;
    email: string;
    phone: string;
    user_avatar: File | string | null;
    remove_avatar: boolean;
}

export interface AccountPasswordFormData {
    current_password: string;
    password: string;
    password_confirmation: string;
}

export interface AccountTwoFactorFormData {
    two_factor_enabled: boolean;
    current_password: string;
}

export interface SessionRow {
    id: string;
    ip_address: string | null;
    user_agent: string | null;
    is_current: boolean;
    last_activity: string | null;
    created_at: string | null;
    revoke_url: string;
}

export interface AccountSecurityData {
    username: string;
    email: string;
    two_factor_enabled: boolean;
    last_login_at: string | null;
    last_login_ip: string | null;
}

export interface AccountSecurityUrls {
    dashboard: string;
    settings: string;
    updatePassword: string;
    toggleTwoFactor: string;
    revokeAllSessions: string;
}

export interface AccountSecurityProps {
    account: AccountSecurityData;
    sessions: SessionRow[];
    urls: AccountSecurityUrls;
}
