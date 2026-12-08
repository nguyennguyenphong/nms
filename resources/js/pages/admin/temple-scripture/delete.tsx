import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    TempleScripture,
    TempleScriptureUrls,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface TempleScriptureDeleteProps {
    item: TempleScripture;
    urls: TempleScriptureUrls & { delete: string };
}

export default function TempleScriptureDelete({
    item,
    urls,
}: TempleScriptureDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeScripture() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('templeScripture.deleteTitle', { name: item.title })}>
            <Stack gap="md">
                <PageHeader
                    title={t('templeScripture.deleteTitle', { name: item.title })}
                    description={t('templeScripture.deleteDescription', { name: item.title })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('templeScripture.breadcrumb'), href: urls.index },
                        { label: item.title },
                    ]}
                />

                <SectionCard>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('templeScripture.deleteTitle', { name: item.title })}
                    >
                        {t('templeScripture.deleteDescription', { name: item.title })}
                    </FeedbackAlert>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: item.title })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeScripture}
            />
        </AdminLayout>
    );
}
