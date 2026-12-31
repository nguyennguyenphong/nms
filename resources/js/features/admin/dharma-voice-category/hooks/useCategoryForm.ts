import { dharmaVoiceCategorySchema } from '@/features/admin/dharma-voice-category/schemas/dharmaVoiceCategorySchema';
import type {
    CategoryFormData,
    DharmaVoiceCategory,
} from '@/features/admin/dharma-voice-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/dharma-voice-category/utils/categoryFormData';
import { useCategoryForm as useSharedCategoryForm } from '@/features/admin/shared/category/useCategoryForm';

export default function useCategoryForm(item?: DharmaVoiceCategory) {
    return useSharedCategoryForm<DharmaVoiceCategory, CategoryFormData>(
        item,
        getCategoryFormData,
        serializeCategoryFormData,
        dharmaVoiceCategorySchema,
    );
}
