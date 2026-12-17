import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type { SettingItem } from '@/features/admin/setting/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface SettingDeleteProps {
    item: SettingItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function SettingDelete({ item, urls }: SettingDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function handleDelete() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.settingDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.settingDeleteTitle')}
                    description={t('pageHeader.settingDeleteDescription', {
                        name: item.key_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.settings'),
                            href: urls.index,
                        },
                        { label: item.key_name, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.key_name}
                    description={item.description || item.group_name}
                >
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('pageHeader.settingDeleteTitle')}
                    >
                        {t('pageHeader.settingDeleteDescription', {
                            name: item.key_name,
                        })}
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
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                onClose={() => setConfirmOpened(false)}
                onConfirm={handleDelete}
                title={t('pageHeader.settingDeleteTitle')}
                message={t('pageHeader.settingDeleteDescription', {
                    name: item.key_name,
                })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
            />
        </AdminLayout>
    );
}
