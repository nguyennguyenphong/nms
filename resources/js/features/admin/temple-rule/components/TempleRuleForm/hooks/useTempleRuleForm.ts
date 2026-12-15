import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleRuleFormData,
    TempleRuleFormProps,
} from '@/features/admin/temple-rule/components/TempleRuleForm/types';
import {
    getTempleRuleFormData,
    serializeTempleRuleFormData,
} from '@/features/admin/temple-rule/components/TempleRuleForm/utils/getTempleRuleFormData';

interface UseTempleRuleFormOptions {
    item: TempleRuleFormProps['item'];
    actionUrl: TempleRuleFormProps['actionUrl'];
}

export default function useTempleRuleForm({
    item,
    actionUrl,
}: UseTempleRuleFormOptions) {
    const form = useForm<TempleRuleFormData>(getTempleRuleFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeTempleRuleFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as TempleRuleFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getTempleRuleFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, { preserveScroll: true });
    }

    return { form, submit };
}
