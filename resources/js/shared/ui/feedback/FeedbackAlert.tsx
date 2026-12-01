import { Alert, type AlertProps } from '@mantine/core';
import type { ReactNode } from 'react';

interface FeedbackAlertProps extends AlertProps {
    children: ReactNode;
}

export default function FeedbackAlert({ children, ...props }: FeedbackAlertProps) {
    return (
        <Alert variant="light" radius="md" {...props}>
            {children}
        </Alert>
    );
}
