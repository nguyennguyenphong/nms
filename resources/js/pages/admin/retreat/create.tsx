import { Stack } from '@mantine/core';

import RetreatForm from '@/features/admin/retreat/components/RetreatForm/RetreatForm';
import type {
    RetreatUrls,
    SelectOption,
} from '@/features/admin/retreat/types';
import type { RetreatCategory } from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface RetreatCreateProps {
    categories: RetreatCategory[];
    retreatStatuses: SelectOption[];
    urls: RetreatUrls & { store: string };
}

export default function RetreatCreate({
    categories,
    retreatStatuses,
    urls,
}: RetreatCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.retreatsCreate')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.retreatCreateTitle')}
                    description={t('pageHeader.retreatCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.retreat'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createRetreat') },
                    ]}
                />

                <RetreatForm
                    categories={categories}
                    retreatStatuses={retreatStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
