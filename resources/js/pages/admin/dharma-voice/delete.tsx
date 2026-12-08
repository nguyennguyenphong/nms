import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type { DharmaVoice, DharmaVoiceUrls } from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface DharmaVoiceDeleteProps {
    item: DharmaVoice;
    urls: DharmaVoiceUrls & { delete: string };
}

export default function DharmaVoiceDelete({
    item,
    urls,
}: DharmaVoiceDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeVoice() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('pageHeader.dharmaVoiceTitle', {
                name: item.title,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceDeleteTitle', {
                        name: item.title,
                    })}
                    description={t('pageHeader.dharmaVoiceDeleteDescription', {
                        name: item.title,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.dharmaVoice'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />

                <SectionCard>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('pageHeader.dharmaVoiceDeleteTitle', {
                            name: item.title,
                        })}
                    >
                        {t('pageHeader.dharmaVoiceDeleteDescription', {
                            name: item.title,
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
                message={t('overlay.modal.deleteMessage', {
                    name: item.title,
                })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeVoice}
            />
        </AdminLayout>
    );
}
