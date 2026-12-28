import { memo } from 'react';

import type { SessionRow } from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppBadge,
    AppButton,
    AppGroup,
    AppPaper,
    AppStack,
    AppText,
} from '@/shared/ui';
import { formatUserAgentLabel } from '@/shared/utils/device';

interface AccountSessionRowProps {
    session: SessionRow;
    isRevoking: boolean;
    onRevoke: (sessionId: string, revokeUrl: string) => void;
}

function AccountSessionRowComponent({
    session,
    isRevoking,
    onRevoke,
}: AccountSessionRowProps) {
    const { t } = useTranslation();

    return (
        <AppPaper p="sm">
            <AppGroup justify="space-between" wrap="wrap">
                <AppStack gap={2} miw={0}>
                    <AppGroup gap="xs">
                        <AppText size="sm" fw={600}>
                            {session.ip_address || '-'}
                        </AppText>
                        <AppText size="xs" c="dimmed">
                            {formatUserAgentLabel(session.user_agent)}
                        </AppText>
                        {session.is_current && (
                            <AppBadge size="xs" color="teal" variant="light">
                                {t('accountSecurity.currentSession')}
                            </AppBadge>
                        )}
                    </AppGroup>
                    <AppText
                        size="xs"
                        c="dimmed"
                        truncate
                        title={session.user_agent ?? undefined}
                    >
                        {session.user_agent || '-'}
                    </AppText>
                    <AppText size="xs" c="dimmed">
                        {t('accountSecurity.lastActivity')}:{' '}
                        {session.last_activity || '-'}
                    </AppText>
                </AppStack>

                {!session.is_current && (
                    <AppButton
                        size="xs"
                        color="red"
                        variant="light"
                        loading={isRevoking}
                        onClick={() => onRevoke(session.id, session.revoke_url)}
                    >
                        {t('accountSecurity.revokeSession')}
                    </AppButton>
                )}
            </AppGroup>
        </AppPaper>
    );
}

const AccountSessionRow = memo(AccountSessionRowComponent);

export default AccountSessionRow;
