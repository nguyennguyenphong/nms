import { useForm } from '@inertiajs/react';
import { useEffect, useRef } from 'react';

import type {
    DonationFund,
    FundFormData,
} from '@/features/admin/donation-fund/types';
import {
    getFundFormData,
    serializeFundFormData,
} from '@/features/admin/donation-fund/utils/fundFormData';

export function useFundForm(item?: DonationFund) {
    const isUpdate = Boolean(item);
    const form = useForm<FundFormData>(getFundFormData(item));
    const { setData, setDefaults } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        if (!itemRef.current) {
            return;
        }

        const latestData = getFundFormData(itemRef.current);
        setData(latestData);
        setDefaults(latestData);
    }, [item, setData, setDefaults]);

    form.transform((data) => serializeFundFormData(data) as unknown as FundFormData);

    const submitForm = (actionUrl: string) => {
        if (isUpdate) {
            form.put(actionUrl, { preserveScroll: true });
            return;
        }

        form.post(actionUrl, { preserveScroll: true });
    };

    return {
        form,
        submitForm,
        isUpdate,
    };
}
