import {
    Button,
    type ButtonProps,
} from '@mantine/core';
import type { ButtonHTMLAttributes, ReactNode } from 'react';

interface AppButtonProps extends ButtonProps {
    children: ReactNode;
    type?: ButtonHTMLAttributes<HTMLButtonElement>['type'];
}

export default function AppButton({
    children,
    type = 'button',
    ...props
}: AppButtonProps) {
    return (
        <Button
            type={type}
            radius="md"
            {...props}
        >
            {children}
        </Button>
    );
}
