import { useEffect, useRef } from 'react';

import type {
    CharityActivityFormData,
    CharityActivityFormProps,
} from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import { getCharityActivityFormData } from '@/features/admin/charity-activity/components/CharityActivityForm/utils/getCharityActivityFormData';
import { charityActivitySchema } from '@/features/admin/charity-activity/schemas/charityActivitySchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseCharityActivityFormOptions {
    item: CharityActivityFormProps['item'];
    actionUrl: CharityActivityFormProps['actionUrl'];
}

function serializePayload(data: CharityActivityFormData, isUpdate: boolean) {
    const payload = {
        fund_id: data.fund_id ? Number(data.fund_id) : null,
        type: data.type,
        title: data.title,
        slug: data.slug || null,
        description: data.description || null,
        content: data.content,
        address: data.address || null,
        start_date: data.start_date || null,
        end_date: data.end_date || null,
        target_amount:
            data.target_amount !== '' && data.target_amount !== null
                ? Number(data.target_amount)
                : null,
        status: data.status,
        tags: data.tags,
        thumbnail: data.thumbnail,
        banner: data.banner,
        remove_thumbnail: data.remove_thumbnail,
        remove_banner: data.remove_banner,
        content_setting: {
            is_public: data.is_public,
            is_featured: data.is_featured,
            is_breaking: data.is_breaking,
            is_repeated: data.is_repeated,
            allow_comment: data.allow_comment,
            allow_share: data.allow_share,
            allow_download: data.allow_download,
            allow_print: data.allow_print,
            meta_title: data.meta_title || null,
            meta_slug: data.meta_slug || null,
            meta_description: data.meta_description || null,
            meta_keywords: data.meta_keywords.join(', '),
            canonical_url: data.canonical_url || null,
        },
        ...(isUpdate ? { version: data.version ?? 1, _method: 'put' } : {}),
    };

    return payload as unknown as CharityActivityFormData;
}

export default function useCharityActivityForm({
    item,
    actionUrl,
}: UseCharityActivityFormOptions) {
    const form = useValidatedInertiaForm<CharityActivityFormData>({
        initialValues: getCharityActivityFormData(item),
        schema: charityActivitySchema,
    });
    const { setData, setDefaults, transform, submitWithValidation } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform((data) => serializePayload(data, Boolean(itemRef.current)));
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getCharityActivityFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    const submit = submitWithValidation({
        actionUrl,
        method: 'post',
        visitOptions: { preserveScroll: true, forceFormData: true },
    });

    return {
        form,
        submit,
    };
}
