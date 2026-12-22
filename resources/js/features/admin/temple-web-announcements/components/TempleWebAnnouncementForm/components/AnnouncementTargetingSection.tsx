import type { AnnouncementSectionProps } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import type { SelectOption } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    SectionCard,
    SelectField,
    SwitchField,
} from '@/shared/ui';
import MultiSelectField from '@/shared/ui/forms/MultiSelectField';

interface AnnouncementTargetingSectionProps extends AnnouncementSectionProps {
    audienceTypeOptions: SelectOption[];
    displayChannelOptions: SelectOption[];
    roleOptions: SelectOption[];
    userOptions: SelectOption[];
}

export default function AnnouncementTargetingSection({
    data,
    errors,
    audienceTypeOptions,
    displayChannelOptions,
    roleOptions,
    userOptions,
    onChange,
}: AnnouncementTargetingSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeWebAnnouncements.targetingSectionTitle')}
            description={t(
                'templeWebAnnouncements.targetingSectionDescription',
            )}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('templeWebAnnouncements.audienceType')}
                        data={audienceTypeOptions}
                        value={data.audience_type}
                        error={errors.audience_type}
                        onChange={(value) =>
                            onChange('audience_type', value ?? 'all')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('templeWebAnnouncements.displayChannel')}
                        data={displayChannelOptions}
                        value={data.display_channel}
                        error={errors.display_channel}
                        onChange={(value) =>
                            onChange('display_channel', value ?? 'all')
                        }
                    />
                </AppGrid.Col>

                {data.audience_type === 'roles' && (
                    <AppGrid.Col span={12}>
                        <MultiSelectField
                            required
                            searchable
                            clearable
                            label={t('templeWebAnnouncements.targetRoles')}
                            placeholder={t(
                                'templeWebAnnouncements.targetRolesPlaceholder',
                            )}
                            data={roleOptions}
                            value={data.target_role_ids}
                            error={errors.target_role_ids}
                            onChange={(values) =>
                                onChange('target_role_ids', values)
                            }
                        />
                    </AppGrid.Col>
                )}

                {data.audience_type === 'users' && (
                    <AppGrid.Col span={12}>
                        <MultiSelectField
                            required
                            searchable
                            clearable
                            label={t('templeWebAnnouncements.targetUsers')}
                            placeholder={t(
                                'templeWebAnnouncements.targetUsersPlaceholder',
                            )}
                            data={userOptions}
                            value={data.target_user_ids}
                            error={errors.target_user_ids}
                            onChange={(values) =>
                                onChange('target_user_ids', values)
                            }
                        />
                    </AppGrid.Col>
                )}

                <AppGrid.Col span={12}>
                    <SwitchField
                        label={t('templeWebAnnouncements.autoDispatch')}
                        description={t(
                            'templeWebAnnouncements.autoDispatchHelpText',
                        )}
                        checked={data.auto_dispatch}
                        onChange={(event) =>
                            onChange(
                                'auto_dispatch',
                                event.currentTarget.checked,
                            )
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
