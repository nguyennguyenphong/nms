import { List, Stack, Text } from '@mantine/core';

import type {
    RelatedCampaignSummary,
    TemplateUrls,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface TempleNotificationTemplateDeleteProps {
    item: TempleNotificationTemplate;
    campaignCount: number;
    campaigns: RelatedCampaignSummary[];
    urls: TemplateUrls & { delete: string };
}

export default function TempleNotificationTemplateDeletePage({
    item,
    campaignCount,
    campaigns,
    urls,
}: TempleNotificationTemplateDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('layout.sidebar.deleteNotificationTemplateTitle', {
                name: item.name,
            })}
            pageTitle={t('pageHeader.templeNotificationTemplateDeleteTitle')}
            pageDescription={t(
                'pageHeader.templeNotificationTemplateDeleteDescription',
                { name: item.name },
            )}
            moduleLabel={t(
                'pageHeader.breadcrumbs.templeNotificationTemplate',
            )}
            itemLabel={item.name}
            alertMessage={t(
                'pageHeader.templeNotificationTemplateDeleteDescription',
                { name: item.name },
            )}
            details={
                campaignCount > 0 ? (
                    <Stack gap="xs">
                        <Text size="sm" fw={500}>
                            {t(
                                'templeNotificationTemplate.deleteRelatedCampaigns',
                                {
                                    count: campaignCount,
                                    name: item.name,
                                },
                            )}
                        </Text>
                        <List size="sm" withPadding>
                            {campaigns.map((campaign) => (
                                <List.Item key={campaign.id}>
                                    {campaign.title}
                                </List.Item>
                            ))}
                        </List>
                    </Stack>
                ) : (
                    <Text size="sm" c="dimmed">
                        {t(
                            'templeNotificationTemplate.deleteNoRelatedCampaigns',
                            { name: item.name },
                        )}
                    </Text>
                )
            }
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
