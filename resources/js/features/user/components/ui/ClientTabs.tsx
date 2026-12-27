import { Tabs, type TabsProps } from '@mantine/core';
import clsx from 'clsx';
import type { ReactNode } from 'react';

export interface ClientTabItem {
    value: string;
    label: string;
    icon?: ReactNode;
    badge?: ReactNode;
    disabled?: boolean;
}

export interface ClientTabsProps extends Omit<TabsProps, 'children'> {
    items: ClientTabItem[];
    children: ReactNode;
    className?: string;
}

export default function ClientTabs({
    items,
    children,
    color = '#7c2d12',
    variant = 'pills',
    radius = 'md',
    className,
    ...props
}: ClientTabsProps) {
    return (
        <Tabs
            color={color}
            variant={variant}
            radius={radius}
            className={clsx('w-full', className)}
            {...props}
        >
            <Tabs.List className="flex flex-wrap gap-1.5 pb-2">
                {items.map((item) => (
                    <Tabs.Tab
                        key={item.value}
                        value={item.value}
                        leftSection={item.icon}
                        rightSection={item.badge}
                        disabled={item.disabled}
                        className="font-medium transition-colors"
                    >
                        {item.label}
                    </Tabs.Tab>
                ))}
            </Tabs.List>
            {children}
        </Tabs>
    );
}

export const ClientTabPanel = Tabs.Panel;
