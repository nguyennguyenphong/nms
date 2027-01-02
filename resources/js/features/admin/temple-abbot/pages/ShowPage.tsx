import { lazy } from 'react';

import type {
    SelectOption,
    TempleAbbotItem,
    TempleAbbotUrls,
} from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleAbbotShowProps {
    item: TempleAbbotItem;
    monastics: SelectOption[];
    urls: TempleAbbotUrls & {
        update: string;
        deleteConfirmation: string;
    };
}

const AbbotForm = lazy(
    () =>
        import('@/features/admin/temple-abbot/components/AbbotForm/AbbotForm'),
);

export default function TempleAbbotShowPage({
    item,
    monastics,
    urls,
}: TempleAbbotShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.dharma_name}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeAbbotDetailTitle')}
                    description={t('pageHeader.templeAbbotDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeAbbots'),
                            href: urls.index,
                        },
                        { label: item.dharma_name },
                    ]}
                />

                <LazySection height={360}>
                    <AbbotForm
                        item={item}
                        monastics={monastics}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                        searchMonasticsUrl={urls.searchMonastics}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
