import { lazy } from 'react';

import type {
    SelectOption,
    TempleNewsCategoryOption,
    TempleNewsUrls,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleNewsCreateProps {
    categories: TempleNewsCategoryOption[];
    newsStatuses: SelectOption[];
    newsPriorities: SelectOption[];
    urls: TempleNewsUrls & { store: string };
}

const TempleNewsForm = lazy(
    () =>
        import(
            '@/features/admin/temple-news/components/TempleNewsForm/TempleNewsForm'
        ),
);

export default function TempleNewsCreatePage({
    categories,
    newsStatuses,
    newsPriorities,
    urls,
}: TempleNewsCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.newsCreate')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNewsCreateTitle')}
                    description={t('pageHeader.templeNewsCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeNews'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createTempleNews') },
                    ]}
                />
                <LazySection height={360}>
                    <TempleNewsForm
                        categories={categories}
                        newsStatuses={newsStatuses}
                        newsPriorities={newsPriorities}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
