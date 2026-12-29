import {
    ActionIcon,
    type ActionIconProps,
    type ElementProps,
} from '@mantine/core';
import type { ReactNode } from 'react';

import { useAdminPermissions } from '@/shared/hooks/useAdminPermissions';
import { useButtonLoading } from '@/shared/hooks/useButtonLoading';
import { useTranslation } from '@/shared/i18n';

interface AppActionIconProps
    extends ActionIconProps,
        ElementProps<'button', keyof ActionIconProps> {
    children: ReactNode;
    type?: 'button' | 'submit' | 'reset';
    permission?: string;
}

export default function AppActionIcon({
    children,
    type = 'button',
    loading = false,
    permission,
    ...props
}: AppActionIconProps) {
    const { t } = useTranslation();
    const { abilities, canRead, canUpdate, canDelete, can } = useAdminPermissions();
    const { isLoading, buttonAttributes } = useButtonLoading({
        loading,
    });

    if (permission && !can(permission)) {
        return null;
    }

    // On module index/listing pages, enforce row-level delete & view permissions
    if (abilities.resource !== null && abilities.isListing) {
        const deleteLabel = t('actions.delete');
        const editLabel = t('actions.edit');
        const viewLabel = t('actions.view');
        const titleStr = typeof props.title === 'string' ? props.title : '';
        const ariaStr = typeof props['aria-label'] === 'string' ? props['aria-label'].trim() : '';

        const isDeleteRowAction =
            props.color === 'red' &&
            (titleStr === deleteLabel || ariaStr === deleteLabel || ariaStr.startsWith(`${deleteLabel}:`));

        if (isDeleteRowAction && !canDelete) {
            return null;
        }

        const isEditOrViewRowAction =
            titleStr === editLabel ||
            titleStr === viewLabel ||
            ariaStr === editLabel ||
            ariaStr === viewLabel ||
            ariaStr.startsWith(`${editLabel}:`) ||
            ariaStr.startsWith(`${viewLabel}:`);

        if (isEditOrViewRowAction && !canRead && !canUpdate) {
            return null;
        }
    }

    return (
        <ActionIcon
            type={type}
            radius="md"
            size="md"
            {...props}
            {...buttonAttributes}
            loading={isLoading}
        >
            {children}
        </ActionIcon>
    );
}
