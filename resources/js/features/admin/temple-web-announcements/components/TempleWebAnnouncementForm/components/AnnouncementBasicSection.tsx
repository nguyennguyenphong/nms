import type { AnnouncementSectionProps } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import type { SelectOption } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    SectionCard,
    SelectField,
    TextField,
    TextareaField,
} from '@/shared/ui';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';

interface AnnouncementBasicSectionProps extends AnnouncementSectionProps {
    announcementTypeOptions: SelectOption[];
    priorityOptions: SelectOption[];
}

export default function AnnouncementBasicSection({
    data,
    errors,
    announcementTypeOptions,
    priorityOptions,
    onChange,
}: AnnouncementBasicSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeWebAnnouncements.basicSectionTitle')}
            description={t('templeWebAnnouncements.basicSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        minLength={5}
                        label={t('templeWebAnnouncements.title')}
                        placeholder={t(
                            'templeWebAnnouncements.titlePlaceholder',
                        )}
                        description={t('templeWebAnnouncements.titleHelpText')}
                        value={data.title}
                        error={errors.title}
                        onChange={(event) =>
                            onChange('title', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeWebAnnouncements.slug')}
                        placeholder={t(
                            'templeWebAnnouncements.slugPlaceholder',
                        )}
                        description={t('templeWebAnnouncements.slugHelpText')}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(event) =>
                            onChange('slug', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('templeWebAnnouncements.announcementType')}
                        data={announcementTypeOptions}
                        value={data.announcement_type}
                        error={errors.announcement_type}
                        onChange={(value) =>
                            onChange('announcement_type', value ?? 'general')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('templeWebAnnouncements.priority')}
                        data={priorityOptions}
                        value={data.priority}
                        error={errors.priority}
                        onChange={(value) =>
                            onChange('priority', value ?? 'normal')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <TextareaField
                        label={t('templeWebAnnouncements.summary')}
                        placeholder={t(
                            'templeWebAnnouncements.summaryPlaceholder',
                        )}
                        rows={2}
                        value={data.summary}
                        error={errors.summary}
                        onChange={(event) =>
                            onChange('summary', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <TinyMCEEditor
                        required
                        label={t('templeWebAnnouncements.content')}
                        placeholder={t(
                            'templeWebAnnouncements.contentPlaceholder',
                        )}
                        value={data.content}
                        error={errors.content}
                        toolbar="full"
                        minHeight={420}
                        uploadContext="temple-web-announcements"
                        onChange={(nextValue) => onChange('content', nextValue)}
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
