import { useEffect, useRef } from 'react';

import { donationSchema } from '@/features/admin/donation/schemas/donationSchema';
import type {
    Donation,
    DonationFormData,
} from '@/features/admin/donation/types';
import {
    getDonationFormData,
    serializeDonationFormData,
} from '@/features/admin/donation/utils/donationFormData';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export function useDonationForm(item?: Donation, defaultFundId = '') {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<DonationFormData>({
        initialValues: getDonationFormData(item, defaultFundId),
        schema: donationSchema,
    });
    const { setData, setDefaults, transform, submitWithValidation } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeDonationFormData(data) as unknown as DonationFormData,
        );
    }, [transform]);

    useEffect(() => {
        if (!itemRef.current) {
            return;
        }

        const latestData = getDonationFormData(itemRef.current, defaultFundId);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, defaultFundId, setData, setDefaults]);

    const createSubmitHandler = (actionUrl: string) =>
        submitWithValidation({
            actionUrl,
            method: isUpdate ? 'put' : 'post',
            visitOptions: { preserveScroll: true },
        });

    return {
        form,
        createSubmitHandler,
        isUpdate,
    };
}
