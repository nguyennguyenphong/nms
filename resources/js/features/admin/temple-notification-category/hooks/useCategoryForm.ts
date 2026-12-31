import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';
import { templeNotificationCategorySchema } from '@/features/admin/temple-notification-category/schemas/templeNotificationCategorySchema';
import type {
    CategoryFormData,
    NotificationCategory,
} from '@/features/admin/temple-notification-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/temple-notification-category/utils/categoryFormData';

export default function useCategoryForm(item?: NotificationCategory) {
    return useSharedCategoryForm<NotificationCategory, CategoryFormData>(
        item,
        getCategoryFormData,
        serializeCategoryFormData,
        templeNotificationCategorySchema,
    );
}
