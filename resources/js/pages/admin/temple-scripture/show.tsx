import { Stack } from '@mantine/core';

import ScriptureForm from '@/features/admin/temple-scripture/components/ScriptureForm/ScriptureForm';
import type {
    ScriptureCategoryOption,
    TempleScripture,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureShowProps {
    item: TempleScripture;
    categories: ScriptureCategoryOption[];
    urls: TempleScriptureUrls & { update: string; deleteConfirmation: string };
}

export default function TempleScriptureShow({
    item,
    categories,
    urls,
}: TempleScriptureShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.title}>
            <Stack gap="md">
                <PageHeader
                    title={item.title}
                    description={t('templeScripture.detailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('templeScripture.breadcrumb'), href: urls.index },
                        { label: item.title },
                    ]}
                />

                <ScriptureForm
                    item={item}
                    categories={categories}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
