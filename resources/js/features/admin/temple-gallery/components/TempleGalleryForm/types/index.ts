import type { InertiaFormProps } from '@inertiajs/react';

import type { TempleGalleryFormData } from '@/features/admin/temple-gallery/types';

export type TempleGalleryFormChange = InertiaFormProps<TempleGalleryFormData>['setData'];

export type {
    TempleGalleryFormData,
    TempleGalleryFormProps,
} from '@/features/admin/temple-gallery/types';
