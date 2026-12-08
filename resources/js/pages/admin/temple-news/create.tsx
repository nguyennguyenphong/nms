import { Stack } from '@mantine/core';

import TempleNewsForm from '@/features/admin/temple-news/components/TempleNewsForm/TempleNewsForm';
import type {
    SelectOption,
    TempleNewsCategoryOption,
    TempleNewsUrls,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNewsCreateProps {
    categories: TempleNewsCategoryOption[];
    newsStatuses: SelectOption[];
    newsPriorities: SelectOption[];
    urls: TempleNewsUrls & { store: string };
}

export default function TempleNewsCreate({
    categories,
    newsStatuses,
    newsPriorities,
    urls,
}: TempleNewsCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.newsCreate')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNewsCreateTitle')}
                    description={t('pageHeader.templeNewsCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNews'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createTempleNews') },
                    ]}
                />
                <TempleNewsForm
                    categories={categories}
                    newsStatuses={newsStatuses}
                    newsPriorities={newsPriorities}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
