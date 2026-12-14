import { useForm } from '@inertiajs/react';
import { List, Stack, Text } from '@mantine/core';
import { useState } from 'react';

import type {
    RelatedCampaignSummary,
    TemplateUrls,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface TempleNotificationTemplateDeleteProps {
    item: TempleNotificationTemplate;
    campaignCount: number;
    campaigns: RelatedCampaignSummary[];
    urls: TemplateUrls & { delete: string };
}

export default function TempleNotificationTemplateDelete({
    item,
    campaignCount,
    campaigns,
    urls,
}: TempleNotificationTemplateDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeTemplate() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('layout.sidebar.deleteNotificationTemplateTitle', { name: item.name })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationTemplateDeleteTitle')}
                    description={t('pageHeader.templeNotificationTemplateDeleteDescription', {
                        name: item.name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeNotificationTemplate'),
                            href: urls.index,
                        },
                        { label: item.name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="sm">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.templeNotificationTemplateDeleteTitle')}
                        >
                            {t('pageHeader.templeNotificationTemplateDeleteDescription', {
                                name: item.name,
                            })}
                        </FeedbackAlert>

                        {campaignCount > 0 ? (
                            <Stack gap="xs">
                                <Text size="sm" fw={500}>
                                    {t('templeNotificationTemplate.deleteRelatedCampaigns', {
                                        count: campaignCount,
                                        name: item.name,
                                    })}
                                </Text>
                                <List size="sm" withPadding>
                                    {campaigns.map((campaign) => (
                                        <List.Item key={campaign.id}>{campaign.title}</List.Item>
                                    ))}
                                </List>
                            </Stack>
                        ) : (
                            <Text size="sm" c="dimmed">
                                {t('templeNotificationTemplate.deleteNoRelatedCampaigns', {
                                    name: item.name,
                                })}
                            </Text>
                        )}
                    </Stack>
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
                message={t('overlay.modal.deleteMessage', { name: item.name })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeTemplate}
            />
        </AdminLayout>
    );
}
