import { useEffect, useState } from 'react';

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

interface AudienceOptionsResponse {
    data?: SelectOption[];
}

interface AnnouncementTargetingSectionProps extends AnnouncementSectionProps {
    audienceTypeOptions: SelectOption[];
    displayChannelOptions: SelectOption[];
    roleOptions: SelectOption[];
    userOptions: SelectOption[];
    audienceOptionsUrl: string;
}

function mergeOptions(
    initial: SelectOption[],
    fetched: SelectOption[],
): SelectOption[] {
    const map = new Map<string, SelectOption>();
    for (const item of initial) {
        map.set(item.value, item);
    }
    for (const item of fetched) {
        map.set(item.value, item);
    }

    return Array.from(map.values());
}

export default function AnnouncementTargetingSection({
    data,
    errors,
    audienceTypeOptions,
    displayChannelOptions,
    roleOptions,
    userOptions,
    audienceOptionsUrl,
    onChange,
}: AnnouncementTargetingSectionProps) {
    const { t } = useTranslation();
    const [dynamicRoleOptions, setDynamicRoleOptions] =
        useState<SelectOption[]>(roleOptions);
    const [dynamicUserOptions, setDynamicUserOptions] =
        useState<SelectOption[]>(userOptions);
    const [searchTerm, setSearchTerm] = useState('');
    const [loadingOptions, setLoadingOptions] = useState(false);
    const audienceType = data.audience_type;

    useEffect(() => {
        if (audienceType !== 'roles' && audienceType !== 'users') {
            return;
        }

        const controller = new AbortController();
        const timer = window.setTimeout(async () => {
            setLoadingOptions(true);
            try {
                const params = new URLSearchParams({
                    type: audienceType,
                    search: searchTerm,
                });
                const response = await fetch(
                    `${audienceOptionsUrl}?${params.toString()}`,
                    {
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    },
                );
                if (!response.ok) {
                    return;
                }
                const json =
                    (await response.json()) as AudienceOptionsResponse;
                const fetched = json.data ?? [];
                if (audienceType === 'roles') {
                    setDynamicRoleOptions((prev) =>
                        mergeOptions(prev, fetched),
                    );
                } else {
                    setDynamicUserOptions((prev) =>
                        mergeOptions(prev, fetched),
                    );
                }
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to load audience options:', error);
                }
            } finally {
                if (!controller.signal.aborted) {
                    setLoadingOptions(false);
                }
            }
        }, 250);

        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [audienceOptionsUrl, audienceType, searchTerm]);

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
                        onChange={(value) => {
                            setSearchTerm('');
                            onChange('audience_type', value ?? 'all');
                        }}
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
                            disabled={
                                loadingOptions &&
                                dynamicRoleOptions.length === 0
                            }
                            label={t('templeWebAnnouncements.targetRoles')}
                            placeholder={t(
                                'templeWebAnnouncements.targetRolesPlaceholder',
                            )}
                            data={dynamicRoleOptions}
                            value={data.target_role_ids}
                            error={errors.target_role_ids}
                            onSearchChange={setSearchTerm}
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
                            disabled={
                                loadingOptions &&
                                dynamicUserOptions.length === 0
                            }
                            label={t('templeWebAnnouncements.targetUsers')}
                            placeholder={t(
                                'templeWebAnnouncements.targetUsersPlaceholder',
                            )}
                            data={dynamicUserOptions}
                            value={data.target_user_ids}
                            error={errors.target_user_ids}
                            onSearchChange={setSearchTerm}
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
