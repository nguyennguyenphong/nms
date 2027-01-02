import { lazy } from 'react';

import type { TempleRulePageProps } from '@/features/admin/temple-rule/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleRuleForm = lazy(
    () =>
        import(
            '@/features/admin/temple-rule/components/TempleRuleForm/TempleRuleForm'
        ),
);

export default function TempleRuleIndexPage({
    item,
    urls,
}: TempleRulePageProps) {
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
