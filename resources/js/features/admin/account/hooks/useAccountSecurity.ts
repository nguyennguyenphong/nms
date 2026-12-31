import { router } from '@inertiajs/react';
import { useCallback, useMemo, useState } from 'react';

import {
    accountPasswordFormSchema,
    accountTwoFactorFormSchema,
} from '@/features/admin/account/schemas/accountSchema';
import type {
    AccountPasswordFormData,
    AccountSecurityData,
    AccountSecurityUrls,
    AccountTwoFactorFormData,
} from '@/features/admin/account/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export function useAccountSecurity(
    account: AccountSecurityData,
    urls: AccountSecurityUrls,
) {
    const [revokingAll, setRevokingAll] = useState(false);
    const [revokingSessionId, setRevokingSessionId] = useState<string | null>(
        null,
    );
    const [confirmRevokeAllOpened, setConfirmRevokeAllOpened] = useState(false);

    const passwordForm = useValidatedInertiaForm<AccountPasswordFormData>({
        initialValues: {
            current_password: '',
            password: '',
            password_confirmation: '',
        },
        schema: accountPasswordFormSchema,
    });

    const twoFactorForm = useValidatedInertiaForm<AccountTwoFactorFormData>({
        initialValues: {
            two_factor_enabled: account.two_factor_enabled,
            current_password: '',
        },
        schema: accountTwoFactorFormSchema,
    });

    const handlePasswordSubmit = useMemo(
        () =>
            passwordForm.submitWithValidation({
                actionUrl: urls.updatePassword,
                method: 'put',
                visitOptions: {
                    onSuccess: () => passwordForm.reset(),
                },
            }),
        [passwordForm, urls.updatePassword],
    );

    const handleTwoFactorSubmit = useMemo(
        () =>
            twoFactorForm.submitWithValidation({
                actionUrl: urls.toggleTwoFactor,
                method: 'put',
                visitOptions: {
                    onSuccess: () => twoFactorForm.reset('current_password'),
                },
            }),
        [twoFactorForm, urls.toggleTwoFactor],
    );

    const handleRevokeSession = useCallback(
        (sessionId: string, revokeUrl: string) => {
            if (revokingSessionId !== null) {
                return;
            }
            setRevokingSessionId(sessionId);
            router.delete(revokeUrl, {
                preserveScroll: true,
                onFinish: () => setRevokingSessionId(null),
            });
        },
        [revokingSessionId],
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
        if (revokingAll) {
            return;
        }
        setRevokingAll(true);
        router.delete(urls.revokeAllSessions, {
            preserveScroll: true,
            onFinish: () => {
                setRevokingAll(false);
                setConfirmRevokeAllOpened(false);
            },
        });
    }, [revokingAll, urls.revokeAllSessions]);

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
