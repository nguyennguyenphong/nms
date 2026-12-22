import { lazy } from 'react';

import type { UserSessionShowProps } from '@/features/admin/user-sessions/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const UserSessionDetailCard = lazy(
    () =>
        import(
            '@/features/admin/user-sessions/components/UserSessionDetailCard'
        ),
);

export default function UserSessionShow({ item, urls }: UserSessionShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.userSessionsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={item.username ?? item.ip_address ?? `#${item.id}`}
                    description={t('pageHeader.userSessionsDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.userSessions'),
                            href: urls.index,
                        },
                        { label: item.username ?? `#${item.id}` },
                    ]}
                />

                <LazySection height={360}>
                    <UserSessionDetailCard item={item} urls={urls} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
