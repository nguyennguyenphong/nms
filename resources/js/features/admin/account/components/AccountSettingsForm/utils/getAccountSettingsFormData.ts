import type {
    AccountSettingsData,
    AccountSettingsFormData,
} from '@/features/admin/account/types';

export function getAccountSettingsFormData(
    account: AccountSettingsData,
): AccountSettingsFormData {
    return {
        _method: 'put',
        username: account.username,
        email: account.email,
        phone: account.phone ?? '',
        user_avatar: account.user_avatar,
        remove_avatar: false,
    };
}
