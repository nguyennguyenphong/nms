import { useEffect, useRef } from 'react';

import type { CommentFormValues } from '@/features/admin/comments/components/CommentForm/types';
import { getCommentFormData } from '@/features/admin/comments/components/CommentForm/utils/getCommentFormData';
import { commentsSchema } from '@/features/admin/comments/schemas/commentsSchema';
import type { CommentItem } from '@/features/admin/comments/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseCommentFormOptions {
    item?: CommentItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useCommentForm({
    item,
    actionUrl,
    method = 'post',
}: UseCommentFormOptions) {
    const form = useValidatedInertiaForm<CommentFormValues>({
        initialValues: getCommentFormData(item),
        schema: commentsSchema,
    });
    const { setData, setDefaults, submitWithValidation } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getCommentFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = submitWithValidation({
        actionUrl,
        method,
        visitOptions: { preserveScroll: true },
    });

    return {
        ...form,
        handleSubmit,
    };
}
