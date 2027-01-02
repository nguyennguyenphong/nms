import { lazy } from 'react';

import type { RetreatCategory } from '@/features/admin/retreat-category/types';
import type {
    Retreat,
    RetreatUrls,
    SelectOption,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface RetreatShowProps {
    item: Retreat;
    categories: RetreatCategory[];
    retreatStatuses: SelectOption[];
    urls: RetreatUrls & { update: string; deleteConfirmation: string };
}

const RetreatForm = lazy(
    () =>
        import('@/features/admin/retreat/components/RetreatForm/RetreatForm'),
);

export default function RetreatShowPage({
    item,
    categories,
    retreatStatuses,
    urls,
}: RetreatShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showRetreatTitle', {
                name: item.retreat_name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.retreatTitle')}
                    description={t('pageHeader.retreatDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.retreat'),
                            href: urls.index,
                        },
                        { label: item.retreat_name },
                    ]}
                />

                <LazySection height={360}>
                    <RetreatForm
                        item={item}
                        categories={categories}
                        retreatStatuses={retreatStatuses}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
