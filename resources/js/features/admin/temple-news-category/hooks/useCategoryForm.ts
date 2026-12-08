import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';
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
    );
}
