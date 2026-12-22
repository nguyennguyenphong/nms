import { router, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import { useState } from 'react';

import type {
    TempleWebAnnouncementFormOptions,
    TempleWebAnnouncementItem,
} from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppButton,
    AppGrid,
    AppStack,
    SectionCard,
    SelectField,
    SwitchField,
    TextField,
    TextareaField,
} from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import JsonField from '@/shared/ui/forms/JsonField';
import MultiSelectField from '@/shared/ui/forms/MultiSelectField';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleWebAnnouncementFormProps extends TempleWebAnnouncementFormOptions {
    item?: TempleWebAnnouncementItem;
    actionUrl: string;
    cancelUrl: string;
    dispatchUrl?: string | null;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function TempleWebAnnouncementForm({
    item,
    announcementTypeOptions,
    displayChannelOptions,
    audienceTypeOptions,
    priorityOptions,
    statusOptions,
    roleOptions,
    userOptions,
    actionUrl,
    cancelUrl,
    dispatchUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleWebAnnouncementFormProps) {
    const { t } = useTranslation();
    const [dispatching, setDispatching] = useState(false);

    const { data, setData, post, put, processing, errors } = useForm<{
        title: string;
        slug: string;
        summary: string;
        content: string;
        announcement_type: string;
        display_channel: string;
        audience_type: string;
        target_role_ids: string[];
        target_user_ids: string[];
        action_url: string;
        deep_link: string;
        payload: string;
        priority: string;
        status: string;
        publish_start: string;
        publish_end: string;
        is_pinned: boolean;
        auto_dispatch: boolean;
    }>({
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        summary: item?.summary ?? '',
        content: item?.content ?? '',
        announcement_type: item?.announcement_type ?? 'general',
        display_channel: item?.display_channel ?? 'all',
        audience_type: item?.audience_type ?? 'all',
        target_role_ids: item?.target_role_ids ?? [],
        target_user_ids: item?.target_user_ids ?? [],
        action_url: item?.action_url ?? '',
        deep_link: item?.deep_link ?? '',
        payload: item?.payload ?? '',
        priority: item?.priority ?? 'normal',
        status: item?.status ?? 'draft',
        publish_start: item?.publish_start_input ?? '',
        publish_end: item?.publish_end_input ?? '',
        is_pinned: item ? Boolean(item.is_pinned) : false,
        auto_dispatch: item ? Boolean(item.auto_dispatch) : true,
    });

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (method === 'put') {
            put(actionUrl);
            return;
        }
        post(actionUrl);
    };

    const handleDispatchNow = () => {
        if (!dispatchUrl) {
            return;
        }
        setDispatching(true);
        router.post(
            dispatchUrl,
            {},
            {
                onFinish: () => setDispatching(false),
            },
        );
    };

    return (
        <form onSubmit={handleSubmit}>
            <AppStack gap="md" className="pb-20">
                <SectionCard
                    title={t('templeWebAnnouncements.basicSectionTitle')}
                    description={t(
                        'templeWebAnnouncements.basicSectionDescription',
                    )}
                >
                    <AppGrid>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                label={t('templeWebAnnouncements.title')}
                                placeholder={t(
                                    'templeWebAnnouncements.titlePlaceholder',
                                )}
                                description={t(
                                    'templeWebAnnouncements.titleHelpText',
                                )}
                                value={data.title}
                                error={errors.title}
                                onChange={(event) =>
                                    setData('title', event.currentTarget.value)
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                label={t('templeWebAnnouncements.slug')}
                                placeholder={t(
                                    'templeWebAnnouncements.slugPlaceholder',
                                )}
                                description={t(
                                    'templeWebAnnouncements.slugHelpText',
                                )}
                                value={data.slug}
                                error={errors.slug}
                                onChange={(event) =>
                                    setData('slug', event.currentTarget.value)
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <SelectField
                                required
                                searchable
                                label={t(
                                    'templeWebAnnouncements.announcementType',
                                )}
                                data={announcementTypeOptions}
                                value={data.announcement_type}
                                error={errors.announcement_type}
                                onChange={(value) =>
                                    setData(
                                        'announcement_type',
                                        value ?? 'general',
                                    )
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
                                    setData('priority', value ?? 'normal')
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
                                    setData(
                                        'summary',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={12}>
                            <TextareaField
                                required
                                label={t('templeWebAnnouncements.content')}
                                placeholder={t(
                                    'templeWebAnnouncements.contentPlaceholder',
                                )}
                                rows={6}
                                value={data.content}
                                error={errors.content}
                                onChange={(event) =>
                                    setData(
                                        'content',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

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
                                    setData('audience_type', value ?? 'all')
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <SelectField
                                required
                                label={t(
                                    'templeWebAnnouncements.displayChannel',
                                )}
                                data={displayChannelOptions}
                                value={data.display_channel}
                                error={errors.display_channel}
                                onChange={(value) =>
                                    setData('display_channel', value ?? 'all')
                                }
                            />
                        </AppGrid.Col>

                        {data.audience_type === 'roles' && (
                            <AppGrid.Col span={12}>
                                <MultiSelectField
                                    required
                                    searchable
                                    clearable
                                    label={t(
                                        'templeWebAnnouncements.targetRoles',
                                    )}
                                    placeholder={t(
                                        'templeWebAnnouncements.targetRolesPlaceholder',
                                    )}
                                    data={roleOptions}
                                    value={data.target_role_ids}
                                    error={errors.target_role_ids}
                                    onChange={(values) =>
                                        setData('target_role_ids', values)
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
                                    label={t(
                                        'templeWebAnnouncements.targetUsers',
                                    )}
                                    placeholder={t(
                                        'templeWebAnnouncements.targetUsersPlaceholder',
                                    )}
                                    data={userOptions}
                                    value={data.target_user_ids}
                                    error={errors.target_user_ids}
                                    onChange={(values) =>
                                        setData('target_user_ids', values)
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
                                    setData(
                                        'auto_dispatch',
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

                <SectionCard
                    title={t('templeWebAnnouncements.scheduleSectionTitle')}
                    description={t(
                        'templeWebAnnouncements.scheduleSectionDescription',
                    )}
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
                                    setData('status', value ?? 'draft')
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 4 }}>
                            <TextField
                                type="datetime-local"
                                label={t('templeWebAnnouncements.publishStart')}
                                value={data.publish_start}
                                error={errors.publish_start}
                                onChange={(event) =>
                                    setData(
                                        'publish_start',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 4 }}>
                            <TextField
                                type="datetime-local"
                                label={t('templeWebAnnouncements.publishEnd')}
                                value={data.publish_end}
                                error={errors.publish_end}
                                onChange={(event) =>
                                    setData(
                                        'publish_end',
                                        event.currentTarget.value,
                                    )
                                }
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
                                    setData(
                                        'is_pinned',
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

                <SectionCard
                    title={t('templeWebAnnouncements.mobileSectionTitle')}
                    description={t(
                        'templeWebAnnouncements.mobileSectionDescription',
                    )}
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
                                    setData(
                                        'action_url',
                                        event.currentTarget.value,
                                    )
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
                                    setData(
                                        'deep_link',
                                        event.currentTarget.value,
                                    )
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
                                minRows={3}
                                maxRows={8}
                                onChange={(value) => setData('payload', value)}
                            />
                        </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                  show: true,
                                  href: deleteConfirmationUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    extraRightActions={
                        item && item.status === 'published' && dispatchUrl ? (
                            <AppButton
                                color="teal"
                                variant="light"
                                leftSection={<Icon name="send" size={16} />}
                                loading={dispatching}
                                onClick={handleDispatchNow}
                            >
                                {t('templeWebAnnouncements.dispatchNowButton')}
                            </AppButton>
                        ) : undefined
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
