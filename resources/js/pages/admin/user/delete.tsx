import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type { UserItem, UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface UserDeleteProps {
    item: UserItem;
    urls: UserUrls & { detail: string; delete: string };
}

export default function UserDelete({ item, urls }: UserDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function handleDelete() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.userDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.userDeleteTitle')}
                    description={t('pageHeader.userDeleteDescription', {
                        name: item.username,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.users'),
                            href: urls.index,
                        },
                        { label: item.username, href: urls.detail },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard title={item.username} description={item.email}>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('pageHeader.userDeleteTitle')}
                    >
                        {t('pageHeader.userDeleteDescription', {
                            name: item.username,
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
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: item.username })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={handleDelete}
            />
        </AdminLayout>
    );
}
