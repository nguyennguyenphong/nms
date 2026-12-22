import type { TempleAchievementFormValues } from '@/features/admin/temple-achievements/components/TempleAchievementForm/types';
import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';

export function getTempleAchievementFormData(
    item?: TempleAchievementItem,
): TempleAchievementFormValues {
    return {
        achievement_name: item?.achievement_name ?? '',
        slug: item?.slug ?? '',
        achievement_image: item?.achievement_image ?? null,
        remove_image: false,
        achievement_icon: item?.achievement_icon ?? 'award',
        achievement_icon_color: item?.achievement_icon_color ?? '#228be6',
        display_order: item?.display_order ?? 1,
        is_active: item ? Boolean(item.is_active) : true,
    };
}
