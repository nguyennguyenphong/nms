import { Stack } from '@mantine/core';

import ScriptureForm from '@/features/admin/temple-scripture/components/ScriptureForm/ScriptureForm';
import type {
    ScriptureCategoryOption,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCreateProps {
    categories: ScriptureCategoryOption[];
    urls: TempleScriptureUrls & { store: string };
}

export default function TempleScriptureCreate({
    categories,
    urls,
}: TempleScriptureCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.scripturesCreate')}>
            <Stack gap="md">
                <PageHeader
                    title={t('templeScripture.createTitle')}
                    description={t('templeScripture.createDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('templeScripture.breadcrumb'), href: urls.index },
                        { label: t('templeScripture.createBreadcrumb') },
                    ]}
                />

                <ScriptureForm
                    categories={categories}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
