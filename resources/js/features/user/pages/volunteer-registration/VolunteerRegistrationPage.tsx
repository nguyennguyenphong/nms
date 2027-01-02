import { Head, usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import type { SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_GENDER_OPTIONS,
    MOCK_OPEN_VOLUNTEER_TEAMS,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { volunteerRegistrationSchema } from '@/features/user/schemas/registrationSchemas';
import type {
    ClientSelectOption,
    ClientVolunteerTeamItem,
} from '@/features/user/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import {
    AppBadge,
    AppGrid,
    AppGroup,
    AppPaper,
    AppStack,
    FeedbackAlert,
    SectionCard,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export interface PublicVolunteerRegistrationProps {
    openTeams?: ClientVolunteerTeamItem[];
    genderOptions?: ClientSelectOption[];
    urls?: {
        store: string;
        home: string;
    };
}

export function VolunteerRegistrationView({
    openTeams: propOpenTeams,
    genderOptions: propGenderOptions,
    urls,
}: PublicVolunteerRegistrationProps = {}) {
    const { t } = useTranslation();
    const { flash } = usePage().props;

    const openTeams = propOpenTeams ?? MOCK_OPEN_VOLUNTEER_TEAMS;
    const genderOptions = propGenderOptions ?? MOCK_GENDER_OPTIONS;

    const teamOptions: ClientSelectOption[] = openTeams.map((team) => ({
        value: String(team.id),
        label:
            team.remaining_slots !== null && team.remaining_slots !== undefined
                ? `${team.team_name} (${t('volunteerTeams.remainingSlots')}: ${team.remaining_slots})`
                : team.team_name,
    }));

    const form = useValidatedInertiaForm({
        initialValues: {
            team_id: openTeams[0] ? String(openTeams[0].id) : '',
            full_name: '',
            dharma_name: '',
            gender: 'male',
            date_of_birth: '',
            address: '',
            volunteer_skills: '',
        },
        schema: volunteerRegistrationSchema,
    });

    const resetApplicantFields = () => {
        form.reset(
            'full_name',
            'dharma_name',
            'date_of_birth',
            'address',
            'volunteer_skills',
        );
        form.clearClientErrors();
    };

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (form.processing) {
            return;
        }
        if (!form.validate()) {
            return;
        }

        if (urls?.store) {
            form.post(urls.store, {
                preserveScroll: true,
                onSuccess: resetApplicantFields,
            });
            return;
        }

        notifications.show({
            title: 'Ghi nhận Đăng ký Phụng sự',
            message: `Tri ân phát tâm phụng sự của ${form.data.full_name || 'quý Phật tử'} (Chế độ xem trước).`,
            color: 'teal',
        });
        resetApplicantFields();
    };

    return (
        <>
            <Head title={t('volunteerTeams.publicTitle')} />

            <ClientContainer size="md">
                <AppStack gap="lg">
                    <AppPaper p="lg" radius="md" withBorder className="bg-white">
                        <AppStack gap="xs">
                            <AppGroup justify="space-between" align="center">
                                <AppTitle order={1} className="text-2xl font-bold">
                                    {t('volunteerTeams.publicTitle')}
                                </AppTitle>
                                <AppBadge
                                    color={
                                        openTeams.length > 0 ? 'green' : 'gray'
                                    }
                                    variant="light"
                                >
                                    {openTeams.length > 0
                                        ? t('volunteerTeams.registrationOpen')
                                        : t(
                                              'volunteerTeams.registrationClosed',
                                          )}
                                </AppBadge>
                            </AppGroup>
                            <AppText size="sm" c="dimmed">
                                {t('volunteerTeams.publicSubtitle')}
                            </AppText>
                        </AppStack>
                    </AppPaper>

                    {flash?.message && (
                        <FeedbackAlert
                            color={flash.type === 'error' ? 'red' : 'green'}
                            variant="light"
                        >
                            {flash.message}
                        </FeedbackAlert>
                    )}

                    {openTeams.length === 0 ? (
                        <FeedbackAlert
                            color="orange"
                            variant="light"
                            title={t('volunteerTeams.publicClosedTitle')}
                        >
                            {t('volunteerTeams.publicClosedMessage')}
                        </FeedbackAlert>
                    ) : (
                        <SectionCard
                            title={t('volunteerTeams.publicTitle')}
                            description={t('volunteerTeams.publicSubtitle')}
                        >
                            <form onSubmit={handleSubmit} noValidate>
                                <AppStack gap="md">
                                    <AppGrid>
                                        <AppGrid.Col span={12}>
                                            <SelectField
                                                required
                                                searchable
                                                label={t(
                                                    'volunteerTeams.publicTeamLabel',
                                                )}
                                                placeholder={t(
                                                    'volunteerTeams.publicTeamPlaceholder',
                                                )}
                                                data={teamOptions}
                                                value={
                                                    form.data.team_id || null
                                                }
                                                error={form.errors.team_id}
                                                aria-invalid={Boolean(
                                                    form.errors.team_id,
                                                )}
                                                onChange={(value) =>
                                                    form.setField(
                                                        'team_id',
                                                        value ?? '',
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>

                                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                                            <TextField
                                                required
                                                label={t(
                                                    'volunteerTeams.publicFullName',
                                                )}
                                                placeholder={t(
                                                    'volunteerTeams.publicFullNamePlaceholder',
                                                )}
                                                value={form.data.full_name}
                                                error={form.errors.full_name}
                                                aria-invalid={Boolean(
                                                    form.errors.full_name,
                                                )}
                                                onChange={(event) =>
                                                    form.setField(
                                                        'full_name',
                                                        event.currentTarget
                                                            .value,
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>

                                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                                            <TextField
                                                label={t(
                                                    'volunteerTeams.publicDharmaName',
                                                )}
                                                placeholder={t(
                                                    'volunteerTeams.publicDharmaNamePlaceholder',
                                                )}
                                                value={form.data.dharma_name}
                                                error={form.errors.dharma_name}
                                                aria-invalid={Boolean(
                                                    form.errors.dharma_name,
                                                )}
                                                onChange={(event) =>
                                                    form.setField(
                                                        'dharma_name',
                                                        event.currentTarget
                                                            .value,
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>

                                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                                            <SelectField
                                                required
                                                label={t(
                                                    'volunteerTeams.publicGender',
                                                )}
                                                data={genderOptions}
                                                value={form.data.gender || null}
                                                error={form.errors.gender}
                                                aria-invalid={Boolean(
                                                    form.errors.gender,
                                                )}
                                                onChange={(value) =>
                                                    form.setField(
                                                        'gender',
                                                        value ?? 'male',
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>

                                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                                            <DateField
                                                clearable
                                                label={t(
                                                    'volunteerTeams.publicDateOfBirth',
                                                )}
                                                placeholder={t(
                                                    'volunteerTeams.publicDateOfBirthPlaceholder',
                                                )}
                                                value={
                                                    form.data.date_of_birth ||
                                                    null
                                                }
                                                error={
                                                    form.errors.date_of_birth
                                                }
                                                aria-invalid={Boolean(
                                                    form.errors.date_of_birth,
                                                )}
                                                datePickerProps={{
                                                    maxDate: new Date(),
                                                }}
                                                onChange={(value) =>
                                                    form.setField(
                                                        'date_of_birth',
                                                        typeof value ===
                                                            'string'
                                                            ? value
                                                            : '',
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>

                                        <AppGrid.Col span={12}>
                                            <TextareaField
                                                rows={2}
                                                label={t(
                                                    'volunteerTeams.publicAddress',
                                                )}
                                                placeholder={t(
                                                    'volunteerTeams.publicAddressPlaceholder',
                                                )}
                                                value={form.data.address}
                                                error={form.errors.address}
                                                aria-invalid={Boolean(
                                                    form.errors.address,
                                                )}
                                                onChange={(event) =>
                                                    form.setField(
                                                        'address',
                                                        event.currentTarget
                                                            .value,
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>

                                        <AppGrid.Col span={12}>
                                            <TextareaField
                                                rows={3}
                                                label={t(
                                                    'volunteerTeams.publicSkills',
                                                )}
                                                placeholder={t(
                                                    'volunteerTeams.publicSkillsPlaceholder',
                                                )}
                                                value={
                                                    form.data.volunteer_skills
                                                }
                                                error={
                                                    form.errors.volunteer_skills
                                                }
                                                aria-invalid={Boolean(
                                                    form.errors
                                                        .volunteer_skills,
                                                )}
                                                onChange={(event) =>
                                                    form.setField(
                                                        'volunteer_skills',
                                                        event.currentTarget
                                                            .value,
                                                    )
                                                }
                                            />
                                        </AppGrid.Col>
                                    </AppGrid>

                                    <AppGroup justify="flex-end">
                                        <ClientButton
                                            type="submit"
                                            variant="primary"
                                            loading={form.processing}
                                            leftIcon={
                                                <Icon name="check" size={16} />
                                            }
                                        >
                                            {t('volunteerTeams.publicSubmit')}
                                        </ClientButton>
                                    </AppGroup>
                                </AppStack>
                            </form>
                        </SectionCard>
                    )}
                </AppStack>
            </ClientContainer>
        </>
    );
}

export default function VolunteerRegistrationPage(
    props: PublicVolunteerRegistrationProps,
) {
    return (
        <ClientPortalShell initialRoute="volunteer-registration">
            <VolunteerRegistrationView {...props} />
        </ClientPortalShell>
    );
}
