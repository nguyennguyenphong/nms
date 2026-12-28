import { Badge, Group, Paper, Stack, Text } from '@mantine/core';

import type {
    AccountSecurityData,
    SessionRow,
} from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import { SectionCard } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface AccountSessionsListProps {
    account: AccountSecurityData;
    sessions: SessionRow[];
    revokingAll: boolean;
    confirmRevokeAllOpened: boolean;
    onRevokeSession: (revokeUrl: string) => void;
    onOpenConfirmRevokeAll: () => void;
    onCloseConfirmRevokeAll: () => void;
    onConfirmRevokeAll: () => void;
}

export default function AccountSessionsList({
    account,
    sessions,
    revokingAll,
    confirmRevokeAllOpened,
    onRevokeSession,
    onOpenConfirmRevokeAll,
    onCloseConfirmRevokeAll,
    onConfirmRevokeAll,
}: AccountSessionsListProps) {
    const { t } = useTranslation();

    return (
        <>
            <SectionCard
                title={t('cards.accountSessionsTitle')}
                description={t('cards.accountSessionsDescription')}
            >
                <Stack gap="sm">
                    <Group justify="space-between" wrap="wrap" gap="sm">
                        {account.last_login_at ? (
                            <Text size="xs" c="dimmed">
                                {t('accountSecurity.lastLogin')}:{' '}
                                {account.last_login_at} (
                                {account.last_login_ip || '-'})
                            </Text>
                        ) : (
                            <span />
                        )}

                        <AppButton
                            size="xs"
                            color="red"
                            variant="filled"
                            leftSection={<Icon name="logout" size={14} />}
                            disabled={sessions.length === 0}
                            loading={revokingAll}
                            onClick={onOpenConfirmRevokeAll}
                        >
                            {t('accountSecurity.revokeAllSessions')}
                        </AppButton>
                    </Group>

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
                                            {t('accountSecurity.lastActivity')}:{' '}
                                            {session.last_activity || '-'}
                                        </Text>
                                    </Stack>

                                    {!session.is_current && (
                                        <AppButton
                                            size="xs"
                                            color="red"
                                            variant="light"
                                            onClick={() =>
                                                onRevokeSession(
                                                    session.revoke_url,
                                                )
                                            }
                                        >
                                            {t('accountSecurity.revokeSession')}
                                        </AppButton>
                                    )}
                                </Group>
                            </Paper>
                        ))
                    )}
                </Stack>
            </SectionCard>

            <ConfirmDialog
                opened={confirmRevokeAllOpened}
                title={t('accountSecurity.revokeAllSessionsConfirmTitle')}
                message={t('accountSecurity.revokeAllSessionsConfirmMessage')}
                confirmLabel={t(
                    'accountSecurity.revokeAllSessionsConfirmButton',
                )}
                cancelLabel={t('accountSecurity.cancel')}
                loading={revokingAll}
                onConfirm={onConfirmRevokeAll}
                onClose={onCloseConfirmRevokeAll}
            />
        </>
    );
}
