import { useContext, useId } from 'react';

import { InertiaLoadingButtonContext } from '@/shared/providers/InertiaLoadingProvider';

interface UseButtonLoadingOptions {
    loading?: boolean;
}

export function useButtonLoading({
    loading = false,
}: UseButtonLoadingOptions = {}) {
    const buttonId = useId();
    const activeButtonId = useContext(InertiaLoadingButtonContext);

    return {
        buttonId,
        isLoading: loading || activeButtonId === buttonId,
        buttonAttributes: {
            'data-inertia-button-id': buttonId,
        },
    };
}
