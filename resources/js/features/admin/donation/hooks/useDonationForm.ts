import { useForm } from '@inertiajs/react';
import { useEffect, useRef } from 'react';

import type {
    Donation,
    DonationFormData,
} from '@/features/admin/donation/types';
import {
    getDonationFormData,
    serializeDonationFormData,
} from '@/features/admin/donation/utils/donationFormData';

export function useDonationForm(item?: Donation, defaultFundId = '') {
    const isUpdate = Boolean(item);
    const form = useForm<DonationFormData>(
        getDonationFormData(item, defaultFundId),
    );
    const { setData, setDefaults } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        if (!itemRef.current) {
            return;
        }

        const latestData = getDonationFormData(itemRef.current, defaultFundId);
        setData(latestData);
        setDefaults(latestData);
    }, [item, defaultFundId, setData, setDefaults]);

    form.transform(
        (data) => serializeDonationFormData(data) as unknown as DonationFormData,
    );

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
