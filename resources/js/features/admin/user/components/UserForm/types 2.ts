import type { UserItem } from '@/features/admin/user/types';

export interface UserFormData {
    username: string;
    email: string;
    phone: string;
    password: string;
    is_active: boolean;
    two_factor_enabled: boolean;
    locked_until: string;
    user_avatar: File | string | null;
    remove_user_avatar: boolean;
    image_qr: File | string | null;
    remove_image_qr: boolean;
}

export type UserFormChange = <K extends keyof UserFormData>(
    field: K,
    value: UserFormData[K],
) => void;

export interface UserFormProps {
    item?: UserItem | null;
    actionUrl: string;
    cancelUrl: string;
    lockUrl?: string;
    resetPasswordUrl?: string;
    deleteConfirmationUrl?: string;
}
