import { lazy } from 'react';

import type {
    ScriptureCategoryOption,
    TempleScripture,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleScriptureShowProps {
    item: TempleScripture;
    categories: ScriptureCategoryOption[];
    urls: TempleScriptureUrls & { update: string; deleteConfirmation: string };
}

const ScriptureForm = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture/components/ScriptureForm/ScriptureForm'
        ),
);

export default function TempleScriptureShowPage({
    item,
    categories,
    urls,
}: TempleScriptureShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.title}>
            <AppStack>
                <PageHeader
                    title={item.title}
                    description={t('templeScripture.detailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('templeScripture.breadcrumb'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />

                <LazySection height={360}>
                    <ScriptureForm
                        item={item}
                        categories={categories}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
