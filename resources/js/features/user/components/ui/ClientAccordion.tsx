import { Accordion, type AccordionProps } from '@mantine/core';
import clsx from 'clsx';
import type { ReactNode } from 'react';

export interface ClientAccordionItem {
    value: string;
    title: string;
    subtitle?: string;
    badge?: ReactNode;
    content: ReactNode;
}

export interface ClientAccordionProps extends Omit<AccordionProps, 'children'> {
    items: ClientAccordionItem[];
    className?: string;
}

export default function ClientAccordion({
    items,
    variant = 'separated',
    radius = 'md',
    className,
    ...props
}: ClientAccordionProps) {
    return (
        <Accordion
            variant={variant}
            radius={radius}
            className={clsx('w-full', className)}
            {...props}
        >
            {items.map((item) => (
                <Accordion.Item
                    key={item.value}
                    value={item.value}
                    className="border border-stone-200/90 bg-white transition-shadow hover:shadow-xs"
                >
                    <Accordion.Control>
                        <div className="flex flex-wrap items-center justify-between gap-2 pr-2">
                            <div className="min-w-0">
                                <div className="font-semibold text-stone-900">
                                    {item.title}
                                </div>
                                {item.subtitle && (
                                    <div className="mt-0.5 text-xs text-stone-500">
                                        {item.subtitle}
                                    </div>
                                )}
                            </div>
                            {item.badge}
                        </div>
                    </Accordion.Control>
                    <Accordion.Panel className="text-sm leading-relaxed text-stone-700">
                        {item.content}
                    </Accordion.Panel>
                </Accordion.Item>
            ))}
        </Accordion>
    );
}
