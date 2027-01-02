import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';
import { templeEventCategorySchema } from '@/features/admin/temple-event-category/schemas/templeEventCategorySchema';
import type {
    CategoryFormData,
    EventCategory,
} from '@/features/admin/temple-event-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/temple-event-category/utils/categoryFormData';

export default function useCategoryForm(item?: EventCategory) {
    return useSharedCategoryForm<EventCategory, CategoryFormData>(
        item,
        getCategoryFormData,
        serializeCategoryFormData,
        templeEventCategorySchema,
    );
}
