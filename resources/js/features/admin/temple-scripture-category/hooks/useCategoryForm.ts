import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';
import { templeScriptureCategorySchema } from '@/features/admin/temple-scripture-category/schemas/templeScriptureCategorySchema';
import type {
    CategoryFormData,
    ScriptureCategory,
} from '@/features/admin/temple-scripture-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/temple-scripture-category/utils/categoryFormData';

export default function useCategoryForm(item?: ScriptureCategory) {
    return useSharedCategoryForm<ScriptureCategory, CategoryFormData>(
        item,
        getCategoryFormData,
        serializeCategoryFormData,
        templeScriptureCategorySchema,
    );
}
