import { router } from '@inertiajs/react';

import { useAdminPermissions } from '@/shared/hooks/useAdminPermissions';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

interface AdminCreateButtonProps {
    href?: string | null;
    label?: string;
}

export default function AdminCreateButton({
    href,
    label,
}: AdminCreateButtonProps) {
    const { t } = useTranslation();
    const { abilities, canCreate } = useAdminPermissions();
    const allowed = abilities.resource === null || canCreate;

    if (!href || !allowed) {
        return null;
    }

    const resolvedLabel = label ?? t('actions.create');

    return (
        <AppButton
            leftSection={<Icon name="plus" size={17} />}
            aria-label={resolvedLabel}
            onMouseEnter={() => {
                router.prefetch(href, {}, { cacheFor: '30s' });
            }}
            onClick={() => router.visit(href)}
        >
            {resolvedLabel}
        </AppButton>
    );
}
