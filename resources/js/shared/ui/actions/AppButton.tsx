import {
    Button,
    type ButtonProps,
} from '@mantine/core';
import type { ButtonHTMLAttributes, ReactNode } from 'react';

import { useAdminPermissions } from '@/shared/hooks/useAdminPermissions';
import { useButtonLoading } from '@/shared/hooks/useButtonLoading';
import { useTranslation } from '@/shared/i18n';

interface AppButtonProps
    extends ButtonProps,
        Omit<ButtonHTMLAttributes<HTMLButtonElement>, keyof ButtonProps> {
    children: ReactNode;
    type?: ButtonHTMLAttributes<HTMLButtonElement>['type'];
    permission?: string;
}

export default function AppButton({
    children,
    type = 'button',
    loading = false,
    permission,
    ...props
}: AppButtonProps) {
    const { t } = useTranslation();
    const { abilities, canCreate, can } = useAdminPermissions();
    const { isLoading, buttonAttributes } = useButtonLoading({
        loading,
    });

    if (permission && !can(permission)) {
        return null;
    }

    // Automatically hide module "Create" CTA buttons when the user's role lacks `.create`
    if (abilities.resource !== null && !canCreate && type !== 'submit') {
        const createLabel = t('actions.create');
        const ariaLabel = props['aria-label'];
        if (children === createLabel || ariaLabel === createLabel) {
            return null;
        }
    }

    return (
        <Button
            type={type}
            radius="md"
            size="sm"
            {...props}
            {...buttonAttributes}
            loading={isLoading}
        >
            {children}
        </Button>
    );
}
