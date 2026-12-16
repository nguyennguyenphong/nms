import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface RoleUserDeleteProps {
    item: RoleUserItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function RoleUserDelete({ item, urls }: RoleUserDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});
    const displayLabel = `${item.user_name ?? item.user_id} - ${item.role_name ?? item.role_id}`;

    function handleDelete() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.roleUserDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleUserDeleteTitle')}
                    description={t('pageHeader.roleUserDeleteDescription', {
                        name: displayLabel,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.roleUsers'),
                            href: urls.list,
                        },
                        { label: displayLabel, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.user_name || String(item.user_id)}
                    description={item.role_name || String(item.role_id)}
                >
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('pageHeader.roleUserDeleteTitle')}
                    >
                        {t('pageHeader.roleUserDeleteDescription', {
                            name: displayLabel,
                        })}
                    </FeedbackAlert>
                </SectionCard>

                <AppActions
                    back={{ href: urls.list, label: t('actions.cancel') }}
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
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: displayLabel })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={handleDelete}
            />
        </AdminLayout>
    );
}
