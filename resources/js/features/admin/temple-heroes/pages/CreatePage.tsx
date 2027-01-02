import { lazy } from 'react';

import type { TempleHeroCreateProps } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleHeroForm = lazy(
    () =>
        import(
            '@/features/admin/temple-heroes/components/TempleHeroForm/TempleHeroForm'
        ),
);

export default function TempleHeroCreatePage({
    menuOptions,
    heroModeOptions,
    sourceTypeOptions,
    urls,
}: TempleHeroCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeHeroesCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeHeroesCreateTitle')}
                    description={t('pageHeader.templeHeroesCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeHeroes'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createTempleHero') },
                    ]}
                />

                <LazySection height={360}>
                    <TempleHeroForm
                        menuOptions={menuOptions}
                        heroModeOptions={heroModeOptions}
                        sourceTypeOptions={sourceTypeOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
