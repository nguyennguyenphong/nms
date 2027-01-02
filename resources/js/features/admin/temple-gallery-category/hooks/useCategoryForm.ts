import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';
import { templeGalleryCategorySchema } from '@/features/admin/temple-gallery-category/schemas/templeGalleryCategorySchema';
import type {
    CategoryFormData,
    GalleryCategory,
} from '@/features/admin/temple-gallery-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/temple-gallery-category/utils/categoryFormData';

export default function useCategoryForm(item?: GalleryCategory) {
    return useSharedCategoryForm<GalleryCategory, CategoryFormData>(
        item,
        getCategoryFormData,
        serializeCategoryFormData,
        templeGalleryCategorySchema,
    );
}
