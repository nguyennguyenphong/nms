import type { TempleMenuFormValues } from '@/features/admin/temple-menus/components/TempleMenuForm/types';
import type { TempleMenuItem } from '@/features/admin/temple-menus/types';

export function getTempleMenuFormData(
    item?: TempleMenuItem,
): TempleMenuFormValues {
    return {
        title: item?.title != null ? String(item.title) : '',
        title_vi: item?.title_vi != null ? String(item.title_vi) : '',
        title_en: item?.title_en != null ? String(item.title_en) : '',
        title_zh: item?.title_zh != null ? String(item.title_zh) : '',
        slug: item?.slug != null ? String(item.slug) : '',
        link: item?.link != null ? String(item.link) : '',
        icon: item?.icon != null ? String(item.icon) : '',
        guard_name: item?.guard_name != null ? String(item.guard_name) : 'admin',
        visibility:
            item?.visibility != null ? String(item.visibility) : 'auth_only',
        type: item?.type != null ? String(item.type) : 'custom',
        target: item?.target != null ? String(item.target) : '_self',
        parent_id: item?.parent_id != null ? String(item.parent_id) : '',
        display_order:
            item?.display_order != null ? Number(item.display_order) : 0,
        is_active: item ? Boolean(item.is_active) : true,
    };
}
