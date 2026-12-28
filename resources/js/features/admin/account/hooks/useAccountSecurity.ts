import { router, useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useCallback, useState } from 'react';

import type {
    AccountSecurityData,
    AccountSecurityUrls,
} from '@/features/admin/account/types';

export function useAccountSecurity(
    account: AccountSecurityData,
    urls: AccountSecurityUrls,
) {
    const [revokingAll, setRevokingAll] = useState(false);
    const [revokingSessionId, setRevokingSessionId] = useState<string | null>(
        null,
    );
    const [confirmRevokeAllOpened, setConfirmRevokeAllOpened] = useState(false);

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const twoFactorForm = useForm({
        two_factor_enabled: account.two_factor_enabled,
        current_password: '',
    });

    const handlePasswordSubmit = useCallback(
        (event: SyntheticEvent) => {
            event.preventDefault();
            passwordForm.put(urls.updatePassword, {
                preserveScroll: true,
                onSuccess: () => passwordForm.reset(),
            });
        },
        [passwordForm, urls.updatePassword],
    );

    const handleTwoFactorSubmit = useCallback(
        (event: SyntheticEvent) => {
            event.preventDefault();
            twoFactorForm.put(urls.toggleTwoFactor, {
                preserveScroll: true,
                onSuccess: () => twoFactorForm.reset('current_password'),
            });
        },
        [twoFactorForm, urls.toggleTwoFactor],
    );

    const handleRevokeSession = useCallback(
        (sessionId: string, revokeUrl: string) => {
            setRevokingSessionId(sessionId);
            router.delete(revokeUrl, {
                preserveScroll: true,
                onFinish: () => setRevokingSessionId(null),
            });
        },
        [],
    );

    const openConfirmRevokeAll = useCallback(() => {
        setConfirmRevokeAllOpened(true);
    }, []);

    const closeConfirmRevokeAll = useCallback(() => {
        if (!revokingAll) {
            setConfirmRevokeAllOpened(false);
        }
    }, [revokingAll]);

    const handleRevokeAllSessions = useCallback(() => {
        setRevokingAll(true);
        router.delete(urls.revokeAllSessions, {
            preserveScroll: true,
            onFinish: () => {
                setRevokingAll(false);
                setConfirmRevokeAllOpened(false);
            },
        });
    }, [urls.revokeAllSessions]);

    return {
        passwordForm,
        twoFactorForm,
        revokingAll,
        revokingSessionId,
        confirmRevokeAllOpened,
        handlePasswordSubmit,
        handleTwoFactorSubmit,
        handleRevokeSession,
        openConfirmRevokeAll,
        closeConfirmRevokeAll,
        handleRevokeAllSessions,
    };
}
