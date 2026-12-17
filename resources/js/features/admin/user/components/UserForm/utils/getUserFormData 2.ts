import type { UserFormData } from '@/features/admin/user/components/UserForm/types';
import type { UserItem } from '@/features/admin/user/types';

export function getUserFormData(item?: UserItem | null): UserFormData {
    return {
        username: item?.username ?? '',
        email: item?.email ?? '',
        phone: item?.phone ?? '',
        password: '',
        is_active: item?.is_active ?? true,
        two_factor_enabled: item?.two_factor_enabled ?? false,
        locked_until: item?.locked_until ?? '',
        user_avatar: item?.user_avatar ?? null,
        remove_user_avatar: false,
        image_qr: item?.image_qr ?? null,
        remove_image_qr: false,
    };
}

export function serializeUserFormData(
    data: UserFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const payload: Record<string, unknown> = {
        username: data.username,
        email: data.email,
        phone: data.phone || null,
        is_active: data.is_active ? 1 : 0,
        two_factor_enabled: data.two_factor_enabled ? 1 : 0,
        locked_until: data.locked_until || null,
        remove_user_avatar: data.remove_user_avatar ? 1 : 0,
        remove_image_qr: data.remove_image_qr ? 1 : 0,
    };

    if (!isUpdate && data.password && data.password.trim() !== '') {
        payload.password = data.password;
    }

    if (data.user_avatar instanceof File) {
        payload.user_avatar = data.user_avatar;
    }

    if (data.image_qr instanceof File) {
        payload.image_qr = data.image_qr;
    }

    if (isUpdate) {
        payload._method = 'put';
    }

    return payload;
}
