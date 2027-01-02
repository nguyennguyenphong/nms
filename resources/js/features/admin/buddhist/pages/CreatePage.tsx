import { lazy } from 'react';

import type { BuddhistUrls, SelectOption } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface BuddhistCreateProps {
    users: SelectOption[];
    genders: SelectOption[];
    urls: BuddhistUrls & { store: string };
}

const BuddhistForm = lazy(
    () => import('@/features/admin/buddhist/components/BuddhistForm/BuddhistForm'),
);

export default function CreatePage({
    users,
    genders,
    urls,
}: BuddhistCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.buddhistCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.buddhistCreateTitle')}
                    description={t('pageHeader.buddhistCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.buddhists'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createBuddhist') },
                    ]}
                />

                <LazySection height={360}>
                    <BuddhistForm
                        users={users}
                        genders={genders}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        searchUsersUrl={urls.searchUsers}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
