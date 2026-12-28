import { Suspense, lazy, memo, useCallback } from 'react';

import AccountSessionRow from '@/features/admin/account/components/AccountSessionRow';
import {
    ACCOUNT_SESSION_LIST_HEIGHT,
    ACCOUNT_SESSION_ROW_ESTIMATE_SIZE,
    ACCOUNT_SESSION_VIRTUALIZE_THRESHOLD,
} from '@/features/admin/account/constants';
import type {
    AccountSecurityData,
    SessionRow,
} from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppButton,
    AppGroup,
    AppStack,
    AppText,
    SectionCard,
    VirtualizedList,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const ConfirmDialog = lazy(() => import('@/shared/ui/overlays/ConfirmDialog'));

interface AccountSessionsListProps {
    account: AccountSecurityData;
    sessions: SessionRow[];
    revokingAll: boolean;
    revokingSessionId: string | null;
    confirmRevokeAllOpened: boolean;
    onRevokeSession: (sessionId: string, revokeUrl: string) => void;
    onOpenConfirmRevokeAll: () => void;
    onCloseConfirmRevokeAll: () => void;
    onConfirmRevokeAll: () => void;
}

function AccountSessionsListComponent({
    account,
    sessions,
    revokingAll,
    revokingSessionId,
    confirmRevokeAllOpened,
    onRevokeSession,
    onOpenConfirmRevokeAll,
    onCloseConfirmRevokeAll,
    onConfirmRevokeAll,
}: AccountSessionsListProps) {
    const { t } = useTranslation();

    const renderSessionRow = useCallback(
        (session: SessionRow) => (
            <div className="pb-2">
                <AccountSessionRow
                    session={session}
                    isRevoking={revokingSessionId === session.id}
                    onRevoke={onRevokeSession}
                />
            </div>
        ),
        [onRevokeSession, revokingSessionId],
    );

    return (
        <>
            <SectionCard
                title={t('cards.accountSessionsTitle')}
                description={t('cards.accountSessionsDescription')}
            >
                <AppStack gap="sm">
                    <AppGroup justify="space-between" wrap="wrap" gap="sm">
                        {account.last_login_at ? (
                            <AppText size="xs" c="dimmed">
                                {t('accountSecurity.lastLogin')}:{' '}
                                {account.last_login_at} (
                                {account.last_login_ip || '-'})
                            </AppText>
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
                    </AppGroup>

                    {sessions.length === 0 ? (
                        <AppText size="sm" c="dimmed">
                            {t('accountSecurity.sessionsEmpty')}
                        </AppText>
                    ) : sessions.length > ACCOUNT_SESSION_VIRTUALIZE_THRESHOLD ? (
                        <VirtualizedList
                            items={sessions}
                            height={ACCOUNT_SESSION_LIST_HEIGHT}
                            estimateSize={ACCOUNT_SESSION_ROW_ESTIMATE_SIZE}
                            ariaLabel={t('cards.accountSessionsTitle')}
                            getItemKey={(session) => session.id}
                            renderItem={renderSessionRow}
                        />
                    ) : (
                        sessions.map((session) => (
                            <AccountSessionRow
                                key={session.id}
                                session={session}
                                isRevoking={revokingSessionId === session.id}
                                onRevoke={onRevokeSession}
                            />
                        ))
                    )}
                </AppStack>
            </SectionCard>

            {confirmRevokeAllOpened && (
                <Suspense fallback={null}>
                    <ConfirmDialog
                        opened={confirmRevokeAllOpened}
                        title={t(
                            'accountSecurity.revokeAllSessionsConfirmTitle',
                        )}
                        message={t(
                            'accountSecurity.revokeAllSessionsConfirmMessage',
                        )}
                        confirmLabel={t(
                            'accountSecurity.revokeAllSessionsConfirmButton',
                        )}
                        cancelLabel={t('accountSecurity.cancel')}
                        loading={revokingAll}
                        onConfirm={onConfirmRevokeAll}
                        onClose={onCloseConfirmRevokeAll}
                    />
                </Suspense>
            )}
        </>
    );
}

const AccountSessionsList = memo(AccountSessionsListComponent);

export default AccountSessionsList;
