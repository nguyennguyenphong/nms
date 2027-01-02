import { useEffect, useState } from 'react';

import { volunteerTeamFormSchema } from '@/features/admin/volunteer-teams/schemas/volunteerTeamsSchema';
import type {
    SelectOption,
    VolunteerTeamItem,
} from '@/features/admin/volunteer-teams/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    AppStack,
    NumberField,
    SectionCard,
    SelectField,
    SwitchField,
    TextField,
    TextareaField,
} from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import DateField from '@/shared/ui/forms/DateField';

interface LeaderOptionsResponse {
    data?: SelectOption[];
}

interface VolunteerTeamFormProps {
    item?: VolunteerTeamItem;
    leaderOptions: SelectOption[];
    leaderOptionsUrl: string;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export default function VolunteerTeamForm({
    item,
    leaderOptions,
    leaderOptionsUrl,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: VolunteerTeamFormProps) {
    const { t } = useTranslation();
    const [dynamicLeaders, setDynamicLeaders] =
        useState<SelectOption[]>(leaderOptions);
    const [leaderSearch, setLeaderSearch] = useState('');

    const {
        data,
        setField,
        processing,
        errors,
        submitWithValidation,
    } = useValidatedInertiaForm<{
        team_name: string;
        slug: string;
        leader_id: string;
        description: string;
        is_active: boolean;
        is_registration_open: boolean;
        registration_opens_at: string;
        registration_closes_at: string;
        max_members: string | number;
    }>({
        initialValues: {
            team_name: item?.team_name ?? '',
            slug: item?.slug ?? '',
            leader_id: item?.leader_id ?? '',
            description: item?.description ?? '',
            is_active: item ? Boolean(item.is_active) : true,
            is_registration_open: Boolean(item?.is_registration_open ?? false),
            registration_opens_at: item?.registration_opens_at_input ?? '',
            registration_closes_at: item?.registration_closes_at_input ?? '',
            max_members: item?.max_members ?? '',
        },
        schema: volunteerTeamFormSchema,
    });

    useEffect(() => {
        if (!leaderSearch.trim()) {
            return;
        }
        const controller = new AbortController();
        const timer = window.setTimeout(async () => {
            try {
                const params = new URLSearchParams({ search: leaderSearch });
                const response = await fetch(
                    `${leaderOptionsUrl}?${params.toString()}`,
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
                    (await response.json()) as LeaderOptionsResponse;
                const fetched = json.data ?? [];
                setDynamicLeaders((prev) => {
                    const map = new Map<string, SelectOption>();
                    for (const row of prev) map.set(row.value, row);
                    for (const row of fetched) map.set(row.value, row);

                    return Array.from(map.values());
                });
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search leaders:', error);
                }
            }
        }, 250);

        return () => {
            controller.abort();
            window.clearTimeout(timer);
        };
    }, [leaderOptionsUrl, leaderSearch]);

    const handleSubmit = submitWithValidation({
        actionUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit} noValidate>
            <AppStack gap="md">
                <SectionCard
                    title={t('volunteerTeams.formTitle')}
                    description={t('volunteerTeams.formDescription')}
                    padding="md"
                >
                    <AppGrid>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                autoFocus
                                minLength={5}
                                maxLength={255}
                                label={t('volunteerTeams.teamName')}
                                placeholder={t(
                                    'volunteerTeams.teamNamePlaceholder',
                                )}
                                description={t(
                                    'volunteerTeams.teamNameHelpText',
                                )}
                                value={data.team_name}
                                error={errors.team_name}
                                onChange={(event) =>
                                    setField(
                                        'team_name',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                maxLength={255}
                                label={t('volunteerTeams.slug')}
                                placeholder={t(
                                    'volunteerTeams.slugPlaceholder',
                                )}
                                description={t('volunteerTeams.slugHelpText')}
                                value={data.slug}
                                error={errors.slug}
                                onChange={(event) =>
                                    setField('slug', event.currentTarget.value)
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={12}>
                            <SelectField
                                searchable
                                clearable
                                label={t('volunteerTeams.leader')}
                                placeholder={t(
                                    'volunteerTeams.leaderPlaceholder',
                                )}
                                description={t('volunteerTeams.leaderHelpText')}
                                data={dynamicLeaders}
                                value={data.leader_id || null}
                                error={errors.leader_id}
                                onSearchChange={setLeaderSearch}
                                onChange={(value) =>
                                    setField('leader_id', value ?? '')
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={12}>
                            <TextareaField
                                rows={4}
                                maxLength={2000}
                                label={t('volunteerTeams.description')}
                                placeholder={t(
                                    'volunteerTeams.descriptionPlaceholder',
                                )}
                                value={data.description}
                                error={errors.description}
                                onChange={(event) =>
                                    setField(
                                        'description',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={12}>
                            <SwitchField
                                label={t('volunteerTeams.isActive')}
                                description={t(
                                    'volunteerTeams.isActiveHelpText',
                                )}
                                checked={data.is_active}
                                onChange={(event) =>
                                    setField(
                                        'is_active',
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>
                </SectionCard>

                <SectionCard
                    title={t('volunteerTeams.registrationTitle')}
                    description={t('volunteerTeams.registrationDescription')}
                    padding="md"
                >
                    <AppGrid>
                        <AppGrid.Col span={12}>
                            <SwitchField
                                label={t('volunteerTeams.isRegistrationOpen')}
                                description={t(
                                    'volunteerTeams.isRegistrationOpenHelpText',
                                )}
                                checked={data.is_registration_open}
                                error={errors.is_registration_open}
                                onChange={(event) =>
                                    setField(
                                        'is_registration_open',
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 4 }}>
                            <DateField
                                mode="datetime"
                                clearable
                                label={t('volunteerTeams.registrationOpensAt')}
                                placeholder={t(
                                    'volunteerTeams.registrationOpensAtPlaceholder',
                                )}
                                value={data.registration_opens_at || null}
                                error={errors.registration_opens_at}
                                dateTimePickerProps={{
                                    timePickerProps: { format: '24h' },
                                }}
                                onChange={(value) =>
                                    setField(
                                        'registration_opens_at',
                                        value ?? '',
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 4 }}>
                            <DateField
                                mode="datetime"
                                clearable
                                label={t('volunteerTeams.registrationClosesAt')}
                                placeholder={t(
                                    'volunteerTeams.registrationClosesAtPlaceholder',
                                )}
                                value={data.registration_closes_at || null}
                                error={errors.registration_closes_at}
                                dateTimePickerProps={{
                                    timePickerProps: { format: '24h' },
                                }}
                                onChange={(value) =>
                                    setField(
                                        'registration_closes_at',
                                        value ?? '',
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                min={1}
                                max={10000}
                                allowNegative={false}
                                allowDecimal={false}
                                label={t('volunteerTeams.maxMembers')}
                                placeholder={t(
                                    'volunteerTeams.maxMembersPlaceholder',
                                )}
                                value={data.max_members}
                                error={errors.max_members}
                                onChange={(value) =>
                                    setField('max_members', value)
                                }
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
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
