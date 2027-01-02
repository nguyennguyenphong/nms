import { useEffect, useRef } from 'react';

import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import { getDharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/utils/getDharmaVoiceFormData';
import { dharmaVoiceSchema } from '@/features/admin/dharma-voice/schemas/dharmaVoiceSchema';
import type { DharmaVoice } from '@/features/admin/dharma-voice/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export default function useDharmaVoiceForm(item?: DharmaVoice) {
    const form = useValidatedInertiaForm<DharmaVoiceFormData>({
        initialValues: getDharmaVoiceFormData(item),
        schema: dharmaVoiceSchema,
    });
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform((data) =>
            itemRef.current
                ? ({
                      ...data,
                      _method: 'put',
                  } as unknown as DharmaVoiceFormData)
                : data,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;

        if (!currentItem) {
            return;
        }

        const latestData = getDharmaVoiceFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    return form;
}
