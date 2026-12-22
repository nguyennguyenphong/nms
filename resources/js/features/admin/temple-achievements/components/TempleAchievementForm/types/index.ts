import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';

export interface TempleAchievementFormValues {
    achievement_name: string;
    slug: string;
    achievement_image: File | string | null;
    remove_image: boolean;
    achievement_icon: string;
    achievement_icon_color: string;
    display_order: number;
    is_active: boolean;
}

export interface TempleAchievementFormProps {
    item?: TempleAchievementItem;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
