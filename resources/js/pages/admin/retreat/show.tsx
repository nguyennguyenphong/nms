import { Stack } from '@mantine/core';

import RetreatForm from '@/features/admin/retreat/components/RetreatForm/RetreatForm';
import type {
    Retreat,
    RetreatUrls,
    SelectOption,
} from '@/features/admin/retreat/types';
import type { RetreatCategory } from '@/features/admin/retreat-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { useTranslation } from '@/shared/i18n';

interface RetreatShowProps {
    item: Retreat;
    categories: RetreatCategory[];
    retreatStatuses: SelectOption[];
    urls: RetreatUrls & { update: string; deleteConfirmation: string };
}

export default function RetreatShow({
    item,
    categories,
    retreatStatuses,
    urls,
}: RetreatShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.showRetreatTitle', { name: item.retreat_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.retreatTitle')}
                    description={t('pageHeader.retreatDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.retreat'), href: urls.index },
                        { label: item.retreat_name },
                    ]}
                />

                <RetreatForm
                    item={item}
                    categories={categories}
                    retreatStatuses={retreatStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
