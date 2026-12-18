import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import type {
    SelectOption,
    TempleNews,
    TempleNewsCategoryOption,
    TempleNewsUrls,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNewsShowProps {
    item: TempleNews;
    categories: TempleNewsCategoryOption[];
    newsStatuses: SelectOption[];
    newsPriorities: SelectOption[];
    urls: TempleNewsUrls & { update: string; deleteConfirmation: string };
}

const TempleNewsForm = lazy(
    () => import('@/features/admin/temple-news/components/TempleNewsForm/TempleNewsForm'),
);

export default function TempleNewsShow({
    item,
    categories,
    newsStatuses,
    newsPriorities,
    urls,
}: TempleNewsShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.showNewsTitle', { name: item.title })}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNewsTitle', { name: item.title })}
                    description={t('pageHeader.templeNewsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNews'), href: urls.index },
                        { label: item.title },
                    ]}
                />
                <LazySection height={360}>
                    <TempleNewsForm
                    item={item}
                    categories={categories}
                    newsStatuses={newsStatuses}
                    newsPriorities={newsPriorities}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
