import { lazy } from 'react';

import type { TempleAchievementShowProps } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleAchievementForm = lazy(
    () =>
        import(
            '@/features/admin/temple-achievements/components/TempleAchievementForm/TempleAchievementForm'
        ),
);

export default function TempleAchievementShowPage({
    item,
    urls,
}: TempleAchievementShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeAchievementsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={item.achievement_name}
                    description={t(
                        'pageHeader.templeAchievementsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeAchievements',
                            ),
                            href: urls.index,
                        },
                        { label: item.achievement_name },
                    ]}
                />

                <LazySection height={320}>
                    <TempleAchievementForm
                        item={item}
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
