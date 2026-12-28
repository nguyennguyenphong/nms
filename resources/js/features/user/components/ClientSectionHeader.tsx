import type { ReactNode } from 'react';

import { ClientBadge, ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import { Icon } from '@/shared/ui/icons/Icon';

export interface ClientSectionHeaderProps {
    eyebrow?: string;
    title: string;
    description?: string;
    actionLabel?: string;
    onAction?: () => void;
    rightSlot?: ReactNode;
}

export default function ClientSectionHeader({
    eyebrow,
    title,
    description,
    actionLabel,
    onAction,
    rightSlot,
}: ClientSectionHeaderProps) {
    return (
        <div className="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div className="max-w-2xl">
                {eyebrow && (
                    <ClientBadge tone="amber" variant="light" className="mb-2">
                        {eyebrow}
                    </ClientBadge>
                )}
                <h2 className="text-xl font-bold tracking-tight text-stone-900 sm:text-2xl">
                    {title}
                </h2>
                {description && (
                    <p className="mt-1 text-sm leading-relaxed text-stone-600">
                        {description}
                    </p>
                )}
            </div>

            {rightSlot ??
                (actionLabel && onAction ? (
                    <ClientButton
                        variant="soft"
                        size="sm"
                        rightIcon={<Icon name="arrowRight" size={16} />}
                        onClick={onAction}
                    >
                        {actionLabel}
                    </ClientButton>
                ) : null)}
        </div>
    );
}
