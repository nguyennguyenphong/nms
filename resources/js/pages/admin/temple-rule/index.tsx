import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import type { TempleRulePageProps } from '@/features/admin/temple-rule/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleRuleForm = lazy(
    () => import('@/features/admin/temple-rule/components/TempleRuleForm/TempleRuleForm'),
);

export default function TempleRuleIndex({ item, urls }: TempleRulePageProps) {
    const { t } = useTranslation();
    const actionUrl = item && urls.update ? urls.update : urls.store;

    return (
        <AdminLayout title={t('layout.sidebar.templeRules')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeRuleTitle')}
                    description={t('pageHeader.templeRuleDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeRule') },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRuleForm item={item} actionUrl={actionUrl} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
