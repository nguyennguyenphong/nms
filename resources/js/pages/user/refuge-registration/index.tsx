import { Head, useForm, usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import type { SyntheticEvent } from 'react';

import type {
    SelectOption,
    TempleRefugePeriodItem,
} from '@/features/admin/temple-refuge-registrations/types';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_GENDER_OPTIONS,
    MOCK_OPEN_REFUGE_PERIOD,
} from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';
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

interface PublicRefugeRegistrationProps {
    openPeriod?: TempleRefugePeriodItem | null;
    genderOptions?: SelectOption[];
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

    const form = useForm({
        full_name: '',
        gender: 'male',
        date_of_birth: '',
        phone: '',
        email: '',
        address: '',
        desired_dharma_name: '',
        note: '',
    });

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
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
                                <AppTitle order={2}>
                                    {t('templeRefugeRegistrations.publicTitle')}
                                </AppTitle>
                                <AppBadge
                                    color={openPeriod ? 'green' : 'gray'}
                                    variant="light"
                                >
                                    {openPeriod
                                        ? t('templeRefugeRegistrations.periodOpenBadge')
                                        : t('templeRefugeRegistrations.periodClosedBadge')}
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
                            title={t('templeRefugeRegistrations.publicClosedTitle')}
                        >
                            {t('templeRefugeRegistrations.publicClosedMessage')}
                        </FeedbackAlert>
                    ) : (
                        <>
                            <SectionCard
                                title={openPeriod.title}
                                description={openPeriod.description ?? undefined}
                            >
                                <AppGroup gap="md" wrap="wrap">
                                    <AppBadge variant="outline" color="blue">
                                        {`${t('templeRefugeRegistrations.ceremonyDate')}: ${openPeriod.ceremony_date_formatted ?? openPeriod.ceremony_date ?? ''}`}
                                    </AppBadge>
                                    {openPeriod.location && (
                                        <AppBadge variant="outline" color="teal">
                                            {`${t('templeRefugeRegistrations.periodLocation')}: ${openPeriod.location}`}
                                        </AppBadge>
                                    )}
                                    <AppBadge variant="outline" color="grape">
                                        {`${t('templeRefugeRegistrations.remainingSlots')}: ${openPeriod.remaining_slots ?? t('templeRefugeRegistrations.unlimitedSlots')}`}
                                    </AppBadge>
                                </AppGroup>
                            </SectionCard>

                            <SectionCard
                                title={t('templeRefugeRegistrations.applicantSectionTitle')}
                                description={t(
                                    'templeRefugeRegistrations.applicantSectionDescription',
                                )}
                            >
                                <form onSubmit={handleSubmit}>
                                    <AppStack gap="md">
                                        <AppGrid>
                                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                                <TextField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.fullName',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.fullNamePlaceholder',
                                                    )}
                                                    value={form.data.full_name}
                                                    error={form.errors.full_name}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            'full_name',
                                                            event.currentTarget.value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={{ base: 12, md: 3 }}>
                                                <SelectField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.gender',
                                                    )}
                                                    data={genderOptions}
                                                    value={form.data.gender || null}
                                                    error={form.errors.gender}
                                                    onChange={(value) =>
                                                        form.setData(
                                                            'gender',
                                                            value ?? 'male',
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={{ base: 12, md: 3 }}>
                                                <DateField
                                                    required
                                                    label={t(
                                                        'templeRefugeRegistrations.dateOfBirth',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.dateOfBirthPlaceholder',
                                                    )}
                                                    value={form.data.date_of_birth || null}
                                                    error={form.errors.date_of_birth}
                                                    datePickerProps={{ maxDate: new Date() }}
                                                    onChange={(value) =>
                                                        form.setData(
                                                            'date_of_birth',
                                                            typeof value === 'string'
                                                                ? value
                                                                : '',
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={{ base: 12, md: 6 }}>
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
                                                    onChange={(event) =>
                                                        form.setData(
                                                            'phone',
                                                            event.currentTarget.value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                                <TextField
                                                    label={t(
                                                        'templeRefugeRegistrations.email',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.emailPlaceholder',
                                                    )}
                                                    value={form.data.email}
                                                    error={form.errors.email}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            'email',
                                                            event.currentTarget.value,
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
                                                    rows={2}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            'address',
                                                            event.currentTarget.value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                                <TextField
                                                    label={t(
                                                        'templeRefugeRegistrations.desiredDharmaName',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.desiredDharmaNamePlaceholder',
                                                    )}
                                                    value={form.data.desired_dharma_name}
                                                    error={form.errors.desired_dharma_name}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            'desired_dharma_name',
                                                            event.currentTarget.value,
                                                        )
                                                    }
                                                />
                                            </AppGrid.Col>

                                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                                <TextField
                                                    label={t(
                                                        'templeRefugeRegistrations.note',
                                                    )}
                                                    placeholder={t(
                                                        'templeRefugeRegistrations.notePlaceholder',
                                                    )}
                                                    value={form.data.note}
                                                    error={form.errors.note}
                                                    onChange={(event) =>
                                                        form.setData(
                                                            'note',
                                                            event.currentTarget.value,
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
                                                leftIcon={<Icon name="check" size={16} />}
                                            >
                                                {t('templeRefugeRegistrations.publicSubmit')}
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

export default function PublicRefugeRegistrationIndex(
    props: PublicRefugeRegistrationProps,
) {
    return (
        <ClientPortalShell initialRoute="refuge-registration">
            <RefugeRegistrationView {...props} />
        </ClientPortalShell>
    );
}
