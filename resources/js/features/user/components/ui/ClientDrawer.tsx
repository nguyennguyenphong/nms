import { Drawer, type DrawerProps } from '@mantine/core';
import type { ReactNode } from 'react';

export interface ClientDrawerProps extends DrawerProps {
    children: ReactNode;
}

export default function ClientDrawer({
    children,
    position = 'right',
    size = 'sm',
    overlayProps,
    ...props
}: ClientDrawerProps) {
    return (
        <Drawer
            position={position}
            size={size}
            overlayProps={{
                backgroundOpacity: 0.45,
                blur: 3,
                ...overlayProps,
            }}
            {...props}
        >
            {children}
        </Drawer>
    );
}
