import { router, useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useState } from 'react';

import type {
    AccountSecurityData,
    AccountSecurityUrls,
} from '@/features/admin/account/types';

export function useAccountSecurity(
    account: AccountSecurityData,
    urls: AccountSecurityUrls,
) {
    const [revokingAll, setRevokingAll] = useState(false);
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

    function handleRevokeSession(revokeUrl: string) {
        router.delete(revokeUrl, {
            preserveScroll: true,
        });
    }

    function openConfirmRevokeAll() {
        setConfirmRevokeAllOpened(true);
    }

    function closeConfirmRevokeAll() {
        if (!revokingAll) {
            setConfirmRevokeAllOpened(false);
        }
    }

    function handleRevokeAllSessions() {
        setRevokingAll(true);
        router.delete(urls.revokeAllSessions, {
            preserveScroll: true,
            onFinish: () => {
                setRevokingAll(false);
                setConfirmRevokeAllOpened(false);
            },
        });
    }

    return {
        passwordForm,
        twoFactorForm,
        revokingAll,
        confirmRevokeAllOpened,
        handlePasswordSubmit,
        handleTwoFactorSubmit,
        handleRevokeSession,
        openConfirmRevokeAll,
        closeConfirmRevokeAll,
        handleRevokeAllSessions,
    };
}
