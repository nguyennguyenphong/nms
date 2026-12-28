import clsx from 'clsx';
import type { ReactNode } from 'react';

export type ClientContainerSize = 'xs' | 'sm' | 'md' | 'lg' | 'xl';

export interface ClientContainerProps {
    children: ReactNode;
    size?: ClientContainerSize;
    className?: string;
}

const SIZE_CLASSES: Record<ClientContainerSize, string> = {
    xs: 'max-w-md',
    sm: 'max-w-2xl',
    md: 'max-w-4xl',
    lg: 'max-w-6xl',
    xl: 'max-w-7xl',
};

export default function ClientContainer({
    children,
    size = 'xl',
    className,
}: ClientContainerProps) {
    return (
        <div
            className={clsx(
                'mx-auto w-full px-4 sm:px-6 lg:px-8',
                SIZE_CLASSES[size],
                className,
            )}
        >
            {children}
        </div>
    );
}
