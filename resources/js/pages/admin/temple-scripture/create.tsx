import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import type {
    ScriptureCategoryOption,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCreateProps {
    categories: ScriptureCategoryOption[];
    urls: TempleScriptureUrls & { store: string };
}

const ScriptureForm = lazy(
    () => import('@/features/admin/temple-scripture/components/ScriptureForm/ScriptureForm'),
);

export default function TempleScriptureCreate({
    categories,
    urls,
}: TempleScriptureCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.scripturesCreate')}>
            <AppStack>
                <PageHeader
                    title={t('templeScripture.createTitle')}
                    description={t('templeScripture.createDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('templeScripture.breadcrumb'), href: urls.index },
                        { label: t('templeScripture.createBreadcrumb') },
                    ]}
                />

                <LazySection height={360}>
                    <ScriptureForm
                    categories={categories}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
