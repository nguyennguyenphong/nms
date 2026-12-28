import { useForm } from '@inertiajs/react';
import { useEffect, useRef, type SyntheticEvent } from 'react';

import type { CommentFormValues } from '@/features/admin/comments/components/CommentForm/types';
import { getCommentFormData } from '@/features/admin/comments/components/CommentForm/utils/getCommentFormData';
import type { CommentItem } from '@/features/admin/comments/types';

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
    const form = useForm<CommentFormValues>(getCommentFormData(item));
    const { setData, setDefaults } = form;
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

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (method === 'put') {
            form.put(actionUrl, { preserveScroll: true });
            return;
        }

        form.post(actionUrl, { preserveScroll: true });
    };

    return {
        ...form,
        handleSubmit,
    };
}
