import {
    Button,
    type ButtonProps,
} from '@mantine/core';
import { useContext, useId, type ButtonHTMLAttributes, type ReactNode } from 'react';

import { InertiaLoadingButtonContext } from '@/shared/providers/InertiaLoadingProvider';

interface AppButtonProps extends ButtonProps, Omit<ButtonHTMLAttributes<HTMLButtonElement>, keyof ButtonProps> {
    children: ReactNode;
    type?: ButtonHTMLAttributes<HTMLButtonElement>['type'];
}

export default function AppButton({
    children,
    type = 'button',
    loading = false,
    ...props
}: AppButtonProps) {
    const buttonId = useId();
    const activeButtonId = useContext(InertiaLoadingButtonContext);

    return (
        <Button
            type={type}
            radius="md"
            size='sm'
            {...props}
            data-inertia-button-id={buttonId}
            loading={loading || activeButtonId === buttonId}
        >
            {children}
        </Button>
    );
}
