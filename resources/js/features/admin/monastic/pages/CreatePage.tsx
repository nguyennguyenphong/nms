import { lazy } from 'react';

import type {
    MonasticUrls,
    SelectOption,
} from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface MonasticCreateProps {
    users: SelectOption[];
    genders: SelectOption[];
    urls: MonasticUrls & { store: string };
}

const MonasticForm = lazy(
    () =>
        import(
            '@/features/admin/monastic/components/MonasticForm/MonasticForm'
        ),
);

export default function CreatePage({
    users,
    genders,
    urls,
}: MonasticCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.monasticCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.monasticCreateTitle')}
                    description={t('pageHeader.monasticCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.monastics'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createMonastic') },
                    ]}
                />

                <LazySection height={360}>
                    <MonasticForm
                        item={null}
                        users={users}
                        genders={genders}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                        searchUsersUrl={urls.searchUsers}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
