import { router, useForm } from '@inertiajs/react';
import { Badge, Group, Paper, Stack, Text } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AppGrid,
    AppStack,
    SectionCard,
    SwitchField,
} from '@/shared/ui';
import PasswordField from '@/shared/ui/forms/PasswordField';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface SessionRow {
    id: string;
    ip_address: string | null;
    user_agent: string | null;
    is_current: boolean;
    last_activity: string | null;
    created_at: string | null;
    revoke_url: string;
}

interface AccountSecurityProps {
    account: {
        username: string;
        email: string;
        two_factor_enabled: boolean;
        last_login_at: string | null;
        last_login_ip: string | null;
    };
    sessions: SessionRow[];
    urls: {
        dashboard: string;
        settings: string;
        updatePassword: string;
        toggleTwoFactor: string;
    };
}

export default function AccountSecurity({
    account,
    sessions,
    urls,
}: AccountSecurityProps) {
    const { t } = useTranslation();

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const twoFactorForm = useForm({
        two_factor_enabled: account.two_factor_enabled,
        current_password: '',
    });

    function handlePasswordSubmit(event: SyntheticEvent) {
        event.preventDefault();
        passwordForm.put(urls.updatePassword, {
            preserveScroll: true,
            onSuccess: () => passwordForm.reset(),
        });
    }

    function handleTwoFactorSubmit(event: SyntheticEvent) {
        event.preventDefault();
        twoFactorForm.put(urls.toggleTwoFactor, {
            preserveScroll: true,
            onSuccess: () => twoFactorForm.reset('current_password'),
        });
    }

    return (
        <AdminLayout title={t('pageHeader.accountSecurityTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.accountSecurityTitle')}
                    description={t('pageHeader.accountSecurityDescription')}
                    breadcrumbs={[
                        {
                            label: t('pageHeader.breadcrumbs.dashboard'),
                            href: urls.dashboard,
                        },
                        { label: t('pageHeader.breadcrumbs.accountSecurity') },
                    ]}
                    actions={
                        <AppButton
                            variant="default"
                            leftSection={<Icon name="settings" size={16} />}
                            onClick={() => router.visit(urls.settings)}
                        >
                            {t('layout.header.settings')}
                        </AppButton>
                    }
                />

                <form onSubmit={handlePasswordSubmit}>
                    <SectionCard
                        title={t('cards.accountPasswordTitle')}
                        description={t('cards.accountPasswordDescription')}
                    >
                        <Stack gap="md">
                            <AppGrid>
                                <AppGrid.Col span={12}>
                                    <PasswordField
                                        required
                                        label={t(
                                            'accountSecurity.currentPassword',
                                        )}
                                        placeholder={t(
                                            'accountSecurity.currentPasswordPlaceholder',
                                        )}
                                        value={
                                            passwordForm.data.current_password
                                        }
                                        error={
                                            passwordForm.errors.current_password
                                        }
                                        onChange={(e) =>
                                            passwordForm.setData(
                                                'current_password',
                                                e.currentTarget.value,
                                            )
                                        }
                                    />
                                </AppGrid.Col>
                                <AppGrid.Col span={{ base: 12, md: 6 }}>
                                    <PasswordField
                                        required
                                        label={t('accountSecurity.newPassword')}
                                        placeholder={t(
                                            'accountSecurity.newPasswordPlaceholder',
                                        )}
                                        value={passwordForm.data.password}
                                        error={passwordForm.errors.password}
                                        onChange={(e) =>
                                            passwordForm.setData(
                                                'password',
                                                e.currentTarget.value,
                                            )
                                        }
                                    />
                                </AppGrid.Col>
                                <AppGrid.Col span={{ base: 12, md: 6 }}>
                                    <PasswordField
                                        required
                                        label={t(
                                            'accountSecurity.confirmPassword',
                                        )}
                                        placeholder={t(
                                            'accountSecurity.confirmPasswordPlaceholder',
                                        )}
                                        value={
                                            passwordForm.data
                                                .password_confirmation
                                        }
                                        error={
                                            passwordForm.errors
                                                .password_confirmation
                                        }
                                        onChange={(e) =>
                                            passwordForm.setData(
                                                'password_confirmation',
                                                e.currentTarget.value,
                                            )
                                        }
                                    />
                                </AppGrid.Col>
                            </AppGrid>
                            <Group justify="flex-end">
                                <AppButton
                                    type="submit"
                                    loading={passwordForm.processing}
                                    leftSection={
                                        <Icon name="lockCheck" size={16} />
                                    }
                                >
                                    {t('accountSecurity.updatePassword')}
                                </AppButton>
                            </Group>
                        </Stack>
                    </SectionCard>
                </form>

                <form onSubmit={handleTwoFactorSubmit}>
                    <SectionCard
                        title={t('cards.accountTwoFactorTitle')}
                        description={t('cards.accountTwoFactorDescription')}
                    >
                        <Stack gap="md">
                            <Group justify="space-between">
                                <SwitchField
                                    label={t(
                                        'accountSecurity.twoFactorToggleLabel',
                                    )}
                                    description={t(
                                        'accountSecurity.twoFactorDescription',
                                    )}
                                    checked={
                                        twoFactorForm.data.two_factor_enabled
                                    }
                                    error={
                                        twoFactorForm.errors.two_factor_enabled
                                    }
                                    onChange={(e) =>
                                        twoFactorForm.setData(
                                            'two_factor_enabled',
                                            e.currentTarget.checked,
                                        )
                                    }
                                />
                                <Badge
                                    color={
                                        account.two_factor_enabled
                                            ? 'green'
                                            : 'gray'
                                    }
                                    variant="light"
                                >
                                    {account.two_factor_enabled
                                        ? t('accountSecurity.twoFactorEnabled')
                                        : t(
                                              'accountSecurity.twoFactorDisabled',
                                          )}
                                </Badge>
                            </Group>

                            <PasswordField
                                required
                                label={t('accountSecurity.currentPassword')}
                                placeholder={t(
                                    'accountSecurity.currentPasswordPlaceholder',
                                )}
                                value={twoFactorForm.data.current_password}
                                error={twoFactorForm.errors.current_password}
                                onChange={(e) =>
                                    twoFactorForm.setData(
                                        'current_password',
                                        e.currentTarget.value,
                                    )
                                }
                            />

                            <Group justify="flex-end">
                                <AppButton
                                    type="submit"
                                    loading={twoFactorForm.processing}
                                    leftSection={
                                        <Icon name="shieldCheck" size={16} />
                                    }
                                >
                                    {t('accountSecurity.twoFactorSave')}
                                </AppButton>
                            </Group>
                        </Stack>
                    </SectionCard>
                </form>

                <SectionCard
                    title={t('cards.accountSessionsTitle')}
                    description={t('cards.accountSessionsDescription')}
                >
                    <Stack gap="sm">
                        {account.last_login_at && (
                            <Text size="xs" c="dimmed">
                                {t('accountSecurity.lastLogin')}:{' '}
                                {account.last_login_at} (
                                {account.last_login_ip || '-'})
                            </Text>
                        )}

                        {sessions.length === 0 ? (
                            <Text size="sm" c="dimmed">
                                {t('accountSecurity.sessionsEmpty')}
                            </Text>
                        ) : (
                            sessions.map((session) => (
                                <Paper
                                    key={session.id}
                                    withBorder
                                    p="sm"
                                    radius="md"
                                >
                                    <Group justify="space-between" wrap="wrap">
                                        <Stack gap={2} miw={0}>
                                            <Group gap="xs">
                                                <Text size="sm" fw={600}>
                                                    {session.ip_address || '-'}
                                                </Text>
                                                {session.is_current && (
                                                    <Badge
                                                        size="xs"
                                                        color="teal"
                                                        variant="light"
                                                    >
                                                        {t(
                                                            'accountSecurity.currentSession',
                                                        )}
                                                    </Badge>
                                                )}
                                            </Group>
                                            <Text size="xs" c="dimmed" truncate>
                                                {session.user_agent || '-'}
                                            </Text>
                                            <Text size="xs" c="dimmed">
                                                {t(
                                                    'accountSecurity.lastActivity',
                                                )}
                                                : {session.last_activity || '-'}
                                            </Text>
                                        </Stack>

                                        {!session.is_current && (
                                            <AppButton
                                                size="xs"
                                                color="red"
                                                variant="light"
                                                onClick={() =>
                                                    router.delete(
                                                        session.revoke_url,
                                                        {
                                                            preserveScroll: true,
                                                        },
                                                    )
                                                }
                                            >
                                                {t(
                                                    'accountSecurity.revokeSession',
                                                )}
                                            </AppButton>
                                        )}
                                    </Group>
                                </Paper>
                            ))
                        )}
                    </Stack>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
