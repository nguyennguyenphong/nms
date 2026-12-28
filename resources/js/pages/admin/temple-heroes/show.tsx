import { lazy } from 'react';

import type { TempleHeroShowProps } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection } from '@/shared/ui';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleHeroForm = lazy(
    () =>
        import('@/features/admin/temple-heroes/components/TempleHeroForm/TempleHeroForm'),
);

export default function TempleHeroShow({
    item,
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    urls,
}: TempleHeroShowProps) {
    const { t } = useTranslation();
    const displayTitle = String(
        item.title ?? t('pageHeader.templeHeroesTitle'),
    );

    return (
        <AdminLayout title={displayTitle}>
            <AppStack>
                <PageHeader
                    title={displayTitle}
                    description={t('pageHeader.templeHeroesShowDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeHeroes'),
                            href: urls.index,
                        },
                        { label: String(item.title ?? `#${item.id}`) },
                    ]}
                />

                <LazySection height={360}>
                    <TempleHeroForm
                        item={item}
                        menuOptions={menuOptions}
                        heroModeOptions={heroModeOptions}
                        sourceTypeOptions={sourceTypeOptions}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        method="put"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
