import { Button, type ButtonProps } from '@mantine/core';
import type { ReactNode } from 'react';

interface AppButtonProps extends ButtonProps {
    children: ReactNode;
}

export default function AppButton({ children, ...props }: AppButtonProps) {
    return (
        <Button radius="md" {...props}>
            {children}
        </Button>
    );
}
