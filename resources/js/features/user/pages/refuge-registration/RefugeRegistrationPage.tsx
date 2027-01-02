import { Head, usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import type { SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_GENDER_OPTIONS,
    MOCK_OPEN_REFUGE_PERIOD,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { refugeRegistrationSchema } from '@/features/user/schemas/registrationSchemas';
import type {
    ClientRefugePeriodItem,
    ClientSelectOption,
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

export interface PublicRefugeRegistrationProps {
    openPeriod?: ClientRefugePeriodItem | null;
    genderOptions?: ClientSelectOption[];
    urls?: {
        store: string;
        home: string;
    };
}

export function RefugeRegistrationView({
    openPeriod: propOpenPeriod,
    genderOptions: propGenderOptions,
    urls,
}: PublicRefugeRegistrationProps = {}) {
    const { t } = useTranslation();
    const { flash } = usePage().props;

    const openPeriod =
        propOpenPeriod !== undefined ? propOpenPeriod : MOCK_OPEN_REFUGE_PERIOD;
    const genderOptions = propGenderOptions ?? MOCK_GENDER_OPTIONS;

    const form = useValidatedInertiaForm({
        initialValues: {
            full_name: '',
            gender: 'male',
            date_of_birth: '',
            phone: '',
            email: '',
            address: '',
            desired_dharma_name: '',
            note: '',
        },
        schema: refugeRegistrationSchema,
    });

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
                onSuccess: () => form.reset(),
            });
            return;
        }

        notifications.show({
            title: 'Ghi nhận Đăng ký Quy y Tam Bảo',
            message: `Chúc mừng ${form.data.full_name || 'quý Phật tử'} đã gửi hồ sơ Quy y thành công (Chế độ xem trước).`,
            color: 'teal',
        });
        form.reset();
    };

    return (
        <>
            <Head title={t('templeRefugeRegistrations.publicTitle')} />

            <ClientContainer size="md">
                <AppStack gap="lg">
                    <AppPaper p="lg" radius="md" withBorder className="bg-white">
                        <AppStack gap="xs">
                            <AppGroup justify="space-between" align="center">
                                <AppTitle order={1} className="text-2xl font-bold">
                                    {t('templeRefugeRegistrations.publicTitle')}
                                </AppTitle>
                                <AppBadge
                                    color={openPeriod ? 'green' : 'gray'}
                                    variant="light"
                                >
                                    {openPeriod
                                        ? t(
                                              'templeRefugeRegistrations.periodOpenBadge',
                                          )
                                        : t(
                                              'templeRefugeRegistrations.periodClosedBadge',
                                          )}
                                </AppBadge>
                            </AppGroup>
                            <AppText size="sm" c="dimmed">
                                {t('templeRefugeRegistrations.publicSubtitle')}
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

                    {!openPeriod ? (
                        <FeedbackAlert
                            color="orange"
                            variant="light"
                            title={t(
                                'templeRefugeRegistrations.publicClosedTitle',
                            )}
                        >
                            {t('templeRefugeRegistrations.publicClosedMessage')}
                        </FeedbackAlert>
                    ) : (
                        <>
                            <SectionCard
                                title={openPeriod.title}
                                description={
                                    openPeriod.description ?? undefined
                                }
                            >
                                <AppGroup gap="md" wrap="wrap">
                                    <AppBadge variant="outline" color="blue">
                                        {`${t('templeRefugeRegistrations.ceremonyDate')}: ${openPeriod.ceremony_date_formatted ?? openPeriod.ceremony_date ?? ''}`}
                                    </AppBadge>
                                    {openPeriod.location && (
                                        <AppBadge
                                            variant="outline"
                                            color="teal"
                                        >
                                            {`${t('templeRefugeRegistrations.periodLocation')}: ${openPeriod.location}`}
                                        </AppBadge>
                                    )}
                                    <AppBadge variant="outline" color="grape">
                                        {`${t('templeRefugeRegistrations.remainingSlots')}: ${openPeriod.remaining_slots ?? t('templeRefugeRegistrations.unlimitedSlots')}`}
                                    </AppBadge>
                                </AppGroup>
                            </SectionCard>

                            <SectionCard
                                title={t(
                                    'templeRefugeRegistrations.applicantSectionTitle',
                                )}
                                description={t(
                                    'templeRefugeRegistrations.applicantSectionDescription',
                                )}
                            >
                                <form onSubmit={handleSubmit} noValidate>
                                    <AppStack gap="md">
                                        <AppGrid>
                                            <AppGrid.Col
                                                span={{ base: 12, md: 6 }}
                                            >
                                                <TextField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.fullName',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.fullNamePlaceholder',
                                                    )}
                                                    value={form.data.full_name}
                                                    error={
                                                        form.errors.full_name
                                                    }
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

                                            <AppGrid.Col
                                                span={{ base: 12, md: 3 }}
                                            >
                                                <SelectField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.gender',
                                                    )}
                                                    data={genderOptions}
                                                    value={
                                                        form.data.gender || null
                                                    }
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

                                            <AppGrid.Col
                                                span={{ base: 12, md: 3 }}
                                            >
                                                <DateField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.dateOfBirth',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.dateOfBirthPlaceholder',
                                                    )}
                                                    value={
                                                        form.data
                                                            .date_of_birth ||
                                                        null
                                                    }
                                                    error={
                                                        form.errors
                                                            .date_of_birth
                                                    }
                                                    aria-invalid={Boolean(
                                                        form.errors
                                                            .date_of_birth,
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

                                            <AppGrid.Col
                                                span={{ base: 12, md: 6 }}
                                            >
                                                <TextField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.phone',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.phonePlaceholder',
                                                    )}
                                                    value={form.data.phone}
                                                    error={form.errors.phone}
                                                    aria-invalid={Boolean(
                                                        form.errors.phone,
                                                    )}
                                                    onChange={(event) =>
                                                        form.setField(
                                                            'phone',
                                                            event.currentTarget
                                                                .value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col
                                                span={{ base: 12, md: 6 }}
                                            >
                                                <TextField
                                                    type="email"
                                                    label={t(
                                                        'templeRefugeRegistrations.email',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.emailPlaceholder',
                                                    )}
                                                    value={form.data.email}
                                                    error={form.errors.email}
                                                    aria-invalid={Boolean(
                                                        form.errors.email,
                                                    )}
                                                    onChange={(event) =>
                                                        form.setField(
                                                            'email',
                                                            event.currentTarget
                                                                .value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={12}>
                                                <TextareaField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.address',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.addressPlaceholder',
                                                    )}
                                                    value={form.data.address}
                                                    error={form.errors.address}
                                                    aria-invalid={Boolean(
                                                        form.errors.address,
                                                    )}
                                                    rows={2}
                                                    onChange={(event) =>
                                                        form.setField(
                                                            'address',
                                                            event.currentTarget
                                                                .value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col
                                                span={{ base: 12, md: 6 }}
                                            >
                                                <TextField
                                                    label={t(
                                                        'templeRefugeRegistrations.desiredDharmaName',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.desiredDharmaNamePlaceholder',
                                                    )}
                                                    value={
                                                        form.data
                                                            .desired_dharma_name
                                                    }
                                                    error={
                                                        form.errors
                                                            .desired_dharma_name
                                                    }
                                                    aria-invalid={Boolean(
                                                        form.errors
                                                            .desired_dharma_name,
                                                    )}
                                                    onChange={(event) =>
                                                        form.setField(
                                                            'desired_dharma_name',
                                                            event.currentTarget
                                                                .value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col
                                                span={{ base: 12, md: 6 }}
                                            >
                                                <TextField
                                                    label={t(
                                                        'templeRefugeRegistrations.note',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.notePlaceholder',
                                                    )}
                                                    value={form.data.note}
                                                    error={form.errors.note}
                                                    aria-invalid={Boolean(
                                                        form.errors.note,
                                                    )}
                                                    onChange={(event) =>
                                                        form.setField(
                                                            'note',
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
                                                    <Icon
                                                        name="check"
                                                        size={16}
                                                    />
                                                }
                                            >
                                                {t(
                                                    'templeRefugeRegistrations.publicSubmit',
                                                )}
                                            </ClientButton>
                                        </AppGroup>
                                    </AppStack>
                                </form>
                            </SectionCard>
                        </>
                    )}
                </AppStack>
            </ClientContainer>
        </>
    );
}

export default function RefugeRegistrationPage(
    props: PublicRefugeRegistrationProps,
) {
    return (
        <ClientPortalShell initialRoute="refuge-registration">
            <RefugeRegistrationView {...props} />
        </ClientPortalShell>
    );
}
