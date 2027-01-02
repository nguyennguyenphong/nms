import { lazy } from 'react';

import type {
    ScriptureCategoryOption,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleScriptureCreateProps {
    categories: ScriptureCategoryOption[];
    urls: TempleScriptureUrls & { store: string };
}

const ScriptureForm = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture/components/ScriptureForm/ScriptureForm'
        ),
);

export default function TempleScriptureCreatePage({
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
                        {
                            label: t('templeScripture.breadcrumb'),
                            href: urls.index,
                        },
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
