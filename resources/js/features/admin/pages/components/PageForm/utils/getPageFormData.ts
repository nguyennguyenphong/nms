import type { PageFormData } from '@/features/admin/pages/components/PageForm/types';
import type { PageItem } from '@/features/admin/pages/types';

export function getPageFormData(
    item?: PageItem | null,
): PageFormData {
    return {
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        version: item?.version ?? '1.0',
        content: item?.content ?? '',
        meta_title: item?.meta_title ?? '',
        meta_description: item?.meta_description ?? '',
        is_active: item?.is_active ?? true,
        is_system: item?.is_system ?? false,
    };
}
