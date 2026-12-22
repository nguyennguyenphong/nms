import type { TempleTagFormValues } from '@/features/admin/temple-tags/components/TempleTagForm/types';
import type { TempleTagItem } from '@/features/admin/temple-tags/types';

export function getTempleTagFormData(item?: TempleTagItem): TempleTagFormValues {
    return {
        name: item?.name ?? '',
        slug: item?.slug ?? '',
    };
}
