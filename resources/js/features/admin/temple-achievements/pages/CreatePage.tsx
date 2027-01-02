import { lazy } from 'react';

import type { TempleAchievementCreateProps } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleAchievementForm = lazy(
    () =>
        import(
            '@/features/admin/temple-achievements/components/TempleAchievementForm/TempleAchievementForm'
        ),
);

export default function TempleAchievementCreatePage({
    urls,
}: TempleAchievementCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeAchievementsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeAchievementsCreateTitle')}
                    description={t(
                        'pageHeader.templeAchievementsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeAchievements',
                            ),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={320}>
                    <TempleAchievementForm
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
