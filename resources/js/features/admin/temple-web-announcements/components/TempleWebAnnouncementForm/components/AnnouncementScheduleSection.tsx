import type { AnnouncementSectionProps } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import type { SelectOption } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SelectField, SwitchField } from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField/DateField';

interface AnnouncementScheduleSectionProps extends AnnouncementSectionProps {
    statusOptions: SelectOption[];
}

export default function AnnouncementScheduleSection({
    data,
    errors,
    statusOptions,
    onChange,
}: AnnouncementScheduleSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeWebAnnouncements.scheduleSectionTitle')}
            description={t('templeWebAnnouncements.scheduleSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label={t('templeWebAnnouncements.status')}
                        data={statusOptions}
                        value={data.status}
                        error={errors.status}
                        onChange={(value) =>
                            onChange('status', value ?? 'draft')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="datetime"
                        label={t('templeWebAnnouncements.publishStart')}
                        placeholder={t('templeWebAnnouncements.publishStart')}
                        value={data.publish_start}
                        error={errors.publish_start}
                        onChange={(nextValue) =>
                            onChange('publish_start', nextValue ?? '')
                        }
                        dateTimePickerProps={{
                            timePickerProps: {
                                format: '24h',
                                withSeconds: true,
                            },
                            clearable: true,
                        }}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="datetime"
                        label={t('templeWebAnnouncements.publishEnd')}
                        placeholder={t('templeWebAnnouncements.publishEnd')}
                        value={data.publish_end}
                        error={errors.publish_end}
                        onChange={(nextValue) =>
                            onChange('publish_end', nextValue ?? '')
                        }
                        dateTimePickerProps={{
                            timePickerProps: {
                                format: '24h',
                                withSeconds: true,
                            },
                            clearable: true,
                        }}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <SwitchField
                        label={t('templeWebAnnouncements.isPinned')}
                        description={t(
                            'templeWebAnnouncements.isPinnedHelpText',
                        )}
                        checked={data.is_pinned}
                        onChange={(event) =>
                            onChange('is_pinned', event.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
