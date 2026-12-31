import { useEffect, useRef } from 'react';

import { donationFundSchema } from '@/features/admin/donation-fund/schemas/donationFundSchema';
import type {
    DonationFund,
    FundFormData,
} from '@/features/admin/donation-fund/types';
import {
    getFundFormData,
    serializeFundFormData,
} from '@/features/admin/donation-fund/utils/fundFormData';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export function useFundForm(item?: DonationFund) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<FundFormData>({
        initialValues: getFundFormData(item),
        schema: donationFundSchema,
    });
    const { setData, setDefaults, transform, submitWithValidation } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) => serializeFundFormData(data) as unknown as FundFormData,
        );
    }, [transform]);

    useEffect(() => {
        if (!itemRef.current) {
            return;
        }

        const latestData = getFundFormData(itemRef.current);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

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
