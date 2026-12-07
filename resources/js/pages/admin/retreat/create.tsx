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
        <AdminLayout title={t('retreat.createTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('retreat.createTitle')}
                    description={t('retreat.createDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('layout.sidebar.retreatsList'), href: urls.index },
                        { label: t('retreat.createTitle') },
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
