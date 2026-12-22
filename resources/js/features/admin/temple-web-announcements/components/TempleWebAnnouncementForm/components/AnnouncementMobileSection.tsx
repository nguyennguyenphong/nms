import type { AnnouncementSectionProps } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, TextField } from '@/shared/ui';
import JsonField from '@/shared/ui/forms/JsonField';

export default function AnnouncementMobileSection({
    data,
    errors,
    onChange,
}: AnnouncementSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeWebAnnouncements.mobileSectionTitle')}
            description={t('templeWebAnnouncements.mobileSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeWebAnnouncements.actionUrl')}
                        placeholder={t(
                            'templeWebAnnouncements.actionUrlPlaceholder',
                        )}
                        value={data.action_url}
                        error={errors.action_url}
                        onChange={(event) =>
                            onChange('action_url', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeWebAnnouncements.deepLink')}
                        placeholder={t(
                            'templeWebAnnouncements.deepLinkPlaceholder',
                        )}
                        value={data.deep_link}
                        error={errors.deep_link}
                        onChange={(event) =>
                            onChange('deep_link', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <JsonField
                        label={t('templeWebAnnouncements.payload')}
                        placeholder={t(
                            'templeWebAnnouncements.payloadPlaceholder',
                        )}
                        description={t(
                            'templeWebAnnouncements.payloadHelpText',
                        )}
                        value={data.payload}
                        error={errors.payload}
                        minRows={5}
                        maxRows={10}
                        onChange={(value) => onChange('payload', value)}
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
