import { router } from '@inertiajs/react';
import { useState } from 'react';

import type { UserSessionItem } from '@/features/admin/user-sessions/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppBadge,
    AppButton,
    AppGrid,
    AppGroup,
    AppStack,
    ConfirmDialog,
    SectionCard,
    StatusBadge,
    TextField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';

interface UserSessionDetailCardProps {
    item: UserSessionItem;
    urls: {
        index: string;
        revoke?: string | null;
        revokeAll?: string | null;
        delete?: string | null;
    };
}

export default function UserSessionDetailCard({
    item,
    urls,
}: UserSessionDetailCardProps) {
    const { t } = useTranslation();
    const [confirmMode, setConfirmMode] = useState<
        'revoke' | 'revokeAll' | 'delete' | null
    >(null);
    const [reason, setReason] = useState('');
    const [loading, setLoading] = useState(false);

    const handleConfirm = () => {
        if (confirmMode === 'revoke' && urls.revoke) {
            setLoading(true);
            router.post(
                urls.revoke,
                { reason },
                {
                    onFinish: () => {
                        setLoading(false);
                        setConfirmMode(null);
                    },
                },
            );
            return;
        }
        if (confirmMode === 'revokeAll' && urls.revokeAll) {
            setLoading(true);
            router.post(
                urls.revokeAll,
                { reason },
                {
                    onFinish: () => {
                        setLoading(false);
                        setConfirmMode(null);
                    },
                },
            );
            return;
        }
        if (confirmMode === 'delete' && urls.delete) {
            setLoading(true);
            router.delete(urls.delete, {
                onFinish: () => {
                    setLoading(false);
                    setConfirmMode(null);
                },
            });
        }
    };

    const deviceKey = `userSessions.devices.${item.device ?? 'other'}` as Parameters<
        typeof t
    >[0];

    return (
        <AppStack gap="md">
            <SectionCard
                title={t('userSessions.detailSectionTitle')}
                description={t('userSessions.detailSectionDescription')}
                actions={
                    item.is_current ? (
                        <AppBadge color="blue" variant="light">
                            {t('userSessions.currentSessionBadge')}
                        </AppBadge>
                    ) : undefined
                }
            >
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.username')}
                        </AppText>
                        <AppText fw={600}>{item.username ?? '-'}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.email')}
                        </AppText>
                        <AppText>{item.email ?? '-'}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.ipAddress')}
                        </AppText>
                        <AppText fw={500}>{item.ip_address ?? '-'}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.device')}
                        </AppText>
                        <AppText>{t(deviceKey)}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={12}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.userAgent')}
                        </AppText>
                        <AppText size="sm" style={{ wordBreak: 'break-all' }}>
                            {item.user_agent ?? '-'}
                        </AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.securityStatus')}
                        </AppText>
                        <StatusBadge
                            status={item.is_suspicious ? 'rejected' : 'active'}
                            labels={{
                                rejected: t('userSessions.suspicious'),
                                active: t('userSessions.normal'),
                            }}
                            mt={4}
                        />
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.sessionState')}
                        </AppText>
                        <StatusBadge
                            status={item.is_active ? 'active' : 'inactive'}
                            labels={{
                                active: t('userSessions.active'),
                                inactive: t('userSessions.revoked'),
                            }}
                            mt={4}
                        />
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.lastActivityAt')}
                        </AppText>
                        <AppText>{item.last_activity_at ?? '-'}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.createdAt')}
                        </AppText>
                        <AppText>{item.created_at ?? '-'}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.expiresAt')}
                        </AppText>
                        <AppText>{item.expires_at ?? '-'}</AppText>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <AppText size="xs" c="dimmed">
                            {t('userSessions.revokedAt')}
                        </AppText>
                        <AppText>{item.revoked_at ?? '-'}</AppText>
                    </AppGrid.Col>

                    {item.suspicious_reason && (
                        <AppGrid.Col span={12}>
                            <AppText size="xs" c="dimmed">
                                {t('userSessions.suspiciousReason')}
                            </AppText>
                            <AppText c="red" fw={500}>
                                {item.suspicious_reason}
                            </AppText>
                        </AppGrid.Col>
                    )}
                </AppGrid>
            </SectionCard>

            <SectionCard
                title={t('userSessions.actionSectionTitle')}
                description={t('userSessions.actionSectionDescription')}
            >
                <AppStack gap="md">
                    {item.is_active && (
                        <TextField
                            label={t('userSessions.revokeReasonLabel')}
                            placeholder={t(
                                'userSessions.revokeReasonPlaceholder',
                            )}
                            value={reason}
                            maxLength={255}
                            onChange={(event) =>
                                setReason(event.currentTarget.value)
                            }
                        />
                    )}

                    <AppGroup justify="space-between" wrap="wrap">
                        <AppButton
                            variant="default"
                            leftSection={<Icon name="arrowLeft" size={16} />}
                            onClick={() => router.visit(urls.index)}
                        >
                            {t('actions.backToList')}
                        </AppButton>

                        <AppGroup gap="xs" wrap="wrap">
                            {item.is_active && urls.revoke && (
                                <AppButton
                                    color="orange"
                                    leftSection={<Icon name="shield" size={16} />}
                                    onClick={() => setConfirmMode('revoke')}
                                >
                                    {t('userSessions.revokeButton')}
                                </AppButton>
                            )}
                            {urls.revokeAll && (
                                <AppButton
                                    color="red"
                                    variant="light"
                                    leftSection={<Icon name="logout" size={16} />}
                                    onClick={() => setConfirmMode('revokeAll')}
                                >
                                    {t('userSessions.revokeAllButton')}
                                </AppButton>
                            )}
                            {urls.delete && (
                                <AppButton
                                    color="red"
                                    leftSection={<Icon name="trash" size={16} />}
                                    onClick={() => setConfirmMode('delete')}
                                >
                                    {t('userSessions.deleteButton')}
                                </AppButton>
                            )}
                        </AppGroup>
                    </AppGroup>
                </AppStack>
            </SectionCard>

            <ConfirmDialog
                opened={confirmMode !== null}
                title={
                    confirmMode === 'revoke'
                        ? t('userSessions.confirmRevokeTitle')
                        : confirmMode === 'revokeAll'
                          ? t('userSessions.confirmRevokeAllTitle')
                          : t('userSessions.confirmDeleteTitle')
                }
                message={
                    confirmMode === 'revoke'
                        ? t('userSessions.confirmRevokeMessage')
                        : confirmMode === 'revokeAll'
                          ? t('userSessions.confirmRevokeAllMessage')
                          : t('userSessions.confirmDeleteMessage')
                }
                confirmLabel={t('actions.confirm')}
                cancelLabel={t('actions.cancel')}
                loading={loading}
                onConfirm={handleConfirm}
                onClose={() => setConfirmMode(null)}
            />
        </AppStack>
    );
}
