import { router } from '@inertiajs/react';
import { Badge, Grid, Group, Paper, Stack, Text } from '@mantine/core';
import { useState } from 'react';

import type {
    UserFormChange,
    UserFormData,
} from '@/features/admin/user/components/UserForm/types';
import type { UserItem } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import DateField from '@/shared/ui/forms/DateField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface UserSecuritySectionProps {
    item?: UserItem | null;
    value: UserFormData;
    errors: Partial<Record<keyof UserFormData, string>>;
    lockUrl?: string;
    onChange: UserFormChange;
}

export default function UserSecuritySection({
    item,
    value,
    errors,
    lockUrl,
    onChange,
}: UserSecuritySectionProps) {
    const { t } = useTranslation();
    const [unlocking, setUnlocking] = useState(false);

    const isCurrentlyLocked = Boolean(
        item?.locked_until && new Date(item.locked_until) > new Date(),
    );

    const handleUnlockNow = () => {
        if (!lockUrl || unlocking) {
            return;
        }
        router.post(
            lockUrl,
            {
                is_active: true,
                locked_until: null,
            },
            {
                preserveScroll: true,
                onStart: () => setUnlocking(true),
                onFinish: () => setUnlocking(false),
            },
        );
    };

    return (
        <SectionCard
            title={t('cards.userSecurity')}
            description={t('cards.userSecurityDescription')}
        >
            <Stack gap="md">
                {isCurrentlyLocked && item?.locked_until && (
                    <FeedbackAlert
                        color="orange"
                        icon={<Icon name="lockCheck" size={18} />}
                    >
                        <Group justify="space-between" align="center" wrap="wrap" gap="sm">
                            <Text size="sm">
                                {t('user.accountLockedAlert', { time: item.locked_until })}
                            </Text>
                            {lockUrl && (
                                <AppButton
                                    type="button"
                                    size="xs"
                                    variant="light"
                                    color="orange"
                                    loading={unlocking}
                                    onClick={handleUnlockNow}
                                >
                                    {t('user.unlockNow')}
                                </AppButton>
                            )}
                        </Group>
                    </FeedbackAlert>
                )}
                <Grid align="center">
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('user.isActive')}
                            checked={value.is_active}
                            error={errors.is_active}
                            onChange={(event) =>
                                onChange('is_active', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('user.twoFactorEnabled')}
                            checked={value.two_factor_enabled}
                            error={errors.two_factor_enabled}
                            onChange={(event) =>
                                onChange('two_factor_enabled', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <DateField
                            mode="datetime"
                            label={t('user.lockedUntil')}
                            placeholder={t('user.lockedUntilPlaceholder')}
                            value={value.locked_until || null}
                            error={errors.locked_until}
                            dateTimePickerProps={{
                                minDate: (() => {
                                    const tomorrow = new Date();
                                    tomorrow.setHours(0, 0, 0, 0);
                                    tomorrow.setDate(tomorrow.getDate() + 1);

                                    return tomorrow;
                                })(),
                            }}
                            clearable
                            onChange={(nextValue) =>
                                onChange(
                                    'locked_until',
                                    typeof nextValue === 'string' ? nextValue : '',
                                )
                            }
                        />
                    </Grid.Col>
                </Grid>

                {item && (
                    <Paper withBorder p="md" radius="md">
                        <Grid>
                            <Grid.Col span={{ base: 12, md: 3 }}>
                                <Text size="xs" c="dimmed">
                                    {t('user.roles')}
                                </Text>
                                <Group gap={4} mt={4} wrap="wrap">
                                    {item.roles.length > 0 ? (
                                        item.roles.map((role) => (
                                            <Badge key={role} variant="dot" color="blue" size="sm">
                                                {role}
                                            </Badge>
                                        ))
                                    ) : (
                                        <Text size="sm">—</Text>
                                    )}
                                </Group>
                            </Grid.Col>

                            <Grid.Col span={{ base: 12, md: 3 }}>
                                <Text size="xs" c="dimmed">
                                    {t('user.lastLoginAt')}
                                </Text>
                                <Text size="sm" fw={500} mt={4}>
                                    {item.last_login_at || '—'}
                                </Text>
                            </Grid.Col>

                            <Grid.Col span={{ base: 12, md: 3 }}>
                                <Text size="xs" c="dimmed">
                                    {t('user.lastLoginIp')}
                                </Text>
                                <Text size="sm" fw={500} mt={4}>
                                    {item.last_login_ip || '—'}
                                </Text>
                            </Grid.Col>

                            <Grid.Col span={{ base: 12, md: 3 }}>
                                <Text size="xs" c="dimmed">
                                    {t('user.loginAttempts')}
                                </Text>
                                <Text size="sm" fw={500} mt={4}>
                                    {item.login_attempts}
                                </Text>
                            </Grid.Col>
                        </Grid>
                    </Paper>
                )}
            </Stack>
        </SectionCard>
    );
}
