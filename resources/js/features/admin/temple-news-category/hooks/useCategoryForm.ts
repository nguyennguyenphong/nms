import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';
import { templeNewsCategorySchema } from '@/features/admin/temple-news-category/schemas/templeNewsCategorySchema';
import type {
    CategoryFormData,
    NewsCategory,
} from '@/features/admin/temple-news-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/temple-news-category/utils/categoryFormData';

export default function useCategoryForm(item?: NewsCategory) {
    return useSharedCategoryForm<NewsCategory, CategoryFormData>(
        item,
        getCategoryFormData,
        serializeCategoryFormData,
        templeNewsCategorySchema,
    );
}
