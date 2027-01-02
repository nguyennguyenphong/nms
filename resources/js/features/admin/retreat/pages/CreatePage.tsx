import { lazy } from 'react';

import type { RetreatCategory } from '@/features/admin/retreat-category/types';
import type {
    RetreatUrls,
    SelectOption,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface RetreatCreateProps {
    categories: RetreatCategory[];
    retreatStatuses: SelectOption[];
    urls: RetreatUrls & { store: string };
}

const RetreatForm = lazy(
    () =>
        import('@/features/admin/retreat/components/RetreatForm/RetreatForm'),
);

export default function RetreatCreatePage({
    categories,
    retreatStatuses,
    urls,
}: RetreatCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.retreatsCreate')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.retreatCreateTitle')}
                    description={t('pageHeader.retreatCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.retreat'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createRetreat') },
                    ]}
                />

                <LazySection height={360}>
                    <RetreatForm
                        categories={categories}
                        retreatStatuses={retreatStatuses}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
