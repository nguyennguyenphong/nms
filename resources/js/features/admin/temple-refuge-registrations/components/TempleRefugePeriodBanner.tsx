import { router, useForm } from '@inertiajs/react';
import { type SyntheticEvent, useState } from 'react';

import type { TempleRefugePeriodItem } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppBadge,
    AppButton,
    AppGrid,
    AppGroup,
    AppModal,
    AppStack,
    FeedbackAlert,
    NumberField,
    SectionCard,
    SwitchField,
    TextareaField,
    TextField,
} from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleRefugePeriodBannerProps {
    activePeriod: TempleRefugePeriodItem | null;
    publicRegisterUrl: string;
    savePeriodUrl: string;
}

export default function TempleRefugePeriodBanner({
    activePeriod,
    publicRegisterUrl,
    savePeriodUrl,
}: TempleRefugePeriodBannerProps) {
    const { t } = useTranslation();
    const [modalOpened, setModalOpened] = useState(false);

    const form = useForm({
        title: activePeriod?.title ?? '',
        ceremony_date: activePeriod?.ceremony_date ?? '',
        max_participants: activePeriod?.max_participants ?? '',
        refuge_master: activePeriod?.refuge_master ?? '',
        location: activePeriod?.location ?? '',
        description: activePeriod?.description ?? '',
        is_open: activePeriod?.is_open ?? true,
        is_active: true,
    });

    const handleToggleOpen = () => {
        if (!activePeriod) {
            setModalOpened(true);
            return;
        }

        const baseUrl = savePeriodUrl.replace(/\/periods$/, '');
        router.patch(
            `${baseUrl}/periods/${activePeriod.id}/toggle`,
            { is_open: !activePeriod.is_open },
            { preserveScroll: true },
        );
    };

    const handleSavePeriod = (event: SyntheticEvent) => {
        event.preventDefault();
        const targetUrl = activePeriod
            ? `${savePeriodUrl}/${activePeriod.id}`
            : savePeriodUrl;

        if (activePeriod) {
            form.put(targetUrl, {
                preserveScroll: true,
                onSuccess: () => setModalOpened(false),
            });
            return;
        }

        form.post(targetUrl, {
            preserveScroll: true,
            onSuccess: () => setModalOpened(false),
        });
    };

    return (
        <>
            <SectionCard
                title={t('templeRefugeRegistrations.periodBannerTitle')}
                description={
                    activePeriod
                        ? `${activePeriod.title} — ${activePeriod.ceremony_date_formatted ?? activePeriod.ceremony_date ?? ''}`
                        : t('templeRefugeRegistrations.periodNotConfigured')
                }
                actions={
                    <AppGroup gap="xs">
                        {activePeriod && (
                            <AppBadge
                                color={activePeriod.is_open ? 'green' : 'gray'}
                                variant="light"
                            >
                                {activePeriod.is_open
                                    ? t('templeRefugeRegistrations.periodOpenBadge')
                                    : t('templeRefugeRegistrations.periodClosedBadge')}
                            </AppBadge>
                        )}
                        <AppButton
                            variant="default"
                            leftSection={<Icon name="settings" size={16} />}
                            onClick={() => setModalOpened(true)}
                        >
                            {t('templeRefugeRegistrations.periodConfigureAction')}
                        </AppButton>
                        <AppButton
                            color={activePeriod?.is_open ? 'orange' : 'green'}
                            leftSection={
                                <Icon
                                    name={activePeriod?.is_open ? 'eyeOff' : 'check'}
                                    size={16}
                                />
                            }
                            onClick={handleToggleOpen}
                        >
                            {activePeriod?.is_open
                                ? t('templeRefugeRegistrations.periodCloseAction')
                                : t('templeRefugeRegistrations.periodOpenAction')}
                        </AppButton>
                    </AppGroup>
                }
            >
                <FeedbackAlert
                    color={activePeriod?.is_open ? 'green' : 'gray'}
                    variant="light"
                >
                    <AppGroup justify="space-between" align="center" wrap="wrap">
                        <span>
                            {activePeriod?.is_open
                                ? t('templeRefugeRegistrations.periodOpenDescription')
                                : t('templeRefugeRegistrations.periodClosedDescription')}
                        </span>
                        <a
                            href={publicRegisterUrl}
                            target="_blank"
                            rel="noreferrer"
                            style={{
                                fontWeight: 600,
                                color: 'var(--mantine-color-blue-6)',
                                textDecoration: 'none',
                            }}
                        >
                            {t('templeRefugeRegistrations.openPublicPage')} →
                        </a>
                    </AppGroup>
                </FeedbackAlert>
            </SectionCard>

            <AppModal
                opened={modalOpened}
                onClose={() => setModalOpened(false)}
                title={t('templeRefugeRegistrations.periodModalTitle')}
                size="lg"
            >
                <form onSubmit={handleSavePeriod}>
                    <AppStack gap="md">
                        <AppGrid>
                            <AppGrid.Col span={12}>
                                <TextField
                                    required
                                    label={t('templeRefugeRegistrations.periodTitle')}
                                    placeholder={t(
                                        'templeRefugeRegistrations.periodTitlePlaceholder',
                                    )}
                                    value={form.data.title}
                                    error={form.errors.title}
                                    onChange={(event) =>
                                        form.setData('title', event.currentTarget.value)
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <DateField
                                    required
                                    label={t('templeRefugeRegistrations.ceremonyDate')}
                                    placeholder={t(
                                        'templeRefugeRegistrations.ceremonyDatePlaceholder',
                                    )}
                                    value={form.data.ceremony_date || null}
                                    error={form.errors.ceremony_date}
                                    onChange={(value) =>
                                        form.setData(
                                            'ceremony_date',
                                            typeof value === 'string' ? value : '',
                                        )
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <NumberField
                                    label={t(
                                        'templeRefugeRegistrations.periodMaxParticipants',
                                    )}
                                    placeholder={t(
                                        'templeRefugeRegistrations.periodMaxParticipantsPlaceholder',
                                    )}
                                    min={1}
                                    value={form.data.max_participants}
                                    error={form.errors.max_participants}
                                    onChange={(value) =>
                                        form.setData('max_participants', value)
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label={t('templeRefugeRegistrations.refugeMaster')}
                                    placeholder={t(
                                        'templeRefugeRegistrations.refugeMasterPlaceholder',
                                    )}
                                    value={form.data.refuge_master}
                                    error={form.errors.refuge_master}
                                    onChange={(event) =>
                                        form.setData(
                                            'refuge_master',
                                            event.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label={t('templeRefugeRegistrations.periodLocation')}
                                    placeholder={t(
                                        'templeRefugeRegistrations.periodLocationPlaceholder',
                                    )}
                                    value={form.data.location}
                                    error={form.errors.location}
                                    onChange={(event) =>
                                        form.setData('location', event.currentTarget.value)
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={12}>
                                <TextareaField
                                    label={t(
                                        'templeRefugeRegistrations.periodDescription',
                                    )}
                                    placeholder={t(
                                        'templeRefugeRegistrations.periodDescriptionPlaceholder',
                                    )}
                                    value={form.data.description}
                                    error={form.errors.description}
                                    rows={3}
                                    onChange={(event) =>
                                        form.setData(
                                            'description',
                                            event.currentTarget.value,
                                        )
                                    }
                                />
                            </AppGrid.Col>

                            <AppGrid.Col span={12}>
                                <SwitchField
                                    label={t('templeRefugeRegistrations.periodIsOpen')}
                                    description={t(
                                        'templeRefugeRegistrations.periodIsOpenHelpText',
                                    )}
                                    checked={form.data.is_open}
                                    onChange={(event) =>
                                        form.setData(
                                            'is_open',
                                            event.currentTarget.checked,
                                        )
                                    }
                                />
                            </AppGrid.Col>
                        </AppGrid>

                        <AppGroup justify="flex-end">
                            <AppButton
                                type="button"
                                variant="default"
                                onClick={() => setModalOpened(false)}
                            >
                                {t('actions.cancel')}
                            </AppButton>
                            <AppButton type="submit" loading={form.processing}>
                                {t('actions.save')}
                            </AppButton>
                        </AppGroup>
                    </AppStack>
                </form>
            </AppModal>
        </>
    );
}
