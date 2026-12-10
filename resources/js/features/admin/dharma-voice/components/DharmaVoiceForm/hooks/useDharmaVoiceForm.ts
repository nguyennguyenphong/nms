import { useForm } from '@inertiajs/react';
import { useEffect, useRef } from 'react';

import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import { getDharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/utils/getDharmaVoiceFormData';
import type { DharmaVoice } from '@/features/admin/dharma-voice/types';

export default function useDharmaVoiceForm(item?: DharmaVoice) {
    const form = useForm<DharmaVoiceFormData>(getDharmaVoiceFormData(item));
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

        const latestData = getDharmaVoiceFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    return form;
}
