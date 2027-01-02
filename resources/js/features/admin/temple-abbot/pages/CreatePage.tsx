import { lazy } from 'react';

import type {
    SelectOption,
    TempleAbbotUrls,
} from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleAbbotCreateProps {
    monastics: SelectOption[];
    urls: TempleAbbotUrls & { store: string };
}

const AbbotForm = lazy(
    () =>
        import('@/features/admin/temple-abbot/components/AbbotForm/AbbotForm'),
);

export default function TempleAbbotCreatePage({
    monastics,
    urls,
}: TempleAbbotCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeAbbotCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeAbbotCreateTitle')}
                    description={t('pageHeader.templeAbbotCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeAbbots'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createTempleAbbot',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <AbbotForm
                        item={null}
                        monastics={monastics}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                        searchMonasticsUrl={urls.searchMonastics}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
