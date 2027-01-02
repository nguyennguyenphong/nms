import { memo, useMemo } from 'react';

import type {
    AccountSettingsData,
    AccountSettingsFormData,
} from '@/features/admin/account/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import {
    AppAvatar,
    AppGroup,
    AppPaper,
    AppStack,
    AppText,
    SectionCard,
    TextField,
} from '@/shared/ui';

interface AccountProfileSectionProps {
    account: AccountSettingsData;
    form: ValidatedInertiaFormReturn<AccountSettingsFormData>;
}

function AccountProfileSectionComponent({
    account,
    form,
}: AccountProfileSectionProps) {
    const { t } = useTranslation();

    const avatarPreviewSrc = useMemo(
        () =>
            typeof form.data.user_avatar === 'string'
                ? form.data.user_avatar
                : null,
        [form.data.user_avatar],
    );

    const initials = useMemo(
        () => (account.username || 'AD').slice(0, 2).toUpperCase(),
        [account.username],
    );

    return (
        <SectionCard
            title={t('cards.accountProfileTitle')}
            description={t('cards.accountProfileDescription')}
        >
            <AppStack gap="md">
                <AppPaper p="sm">
                    <AppGroup gap="sm" wrap="nowrap">
                        <AppAvatar src={avatarPreviewSrc} size={44}>
                            {initials}
                        </AppAvatar>
                        <AppStack gap={2} miw={0}>
                            <AppText size="sm" fw={600} truncate>
                                {form.data.username || account.username}
                            </AppText>
                            <AppText size="xs" c="dimmed" truncate>
                                {form.data.email || account.email}
                            </AppText>
                        </AppStack>
                    </AppGroup>
                </AppPaper>

                <TextField
                    label={t('accountSettings.username')}
                    placeholder={t('accountSettings.usernamePlaceholder')}
                    value={form.data.username}
                    onChange={(event) =>
                        form.setField('username', event.currentTarget.value)
                    }
                    error={form.errors.username}
                    required
                />

                <TextField
                    type="email"
                    label={t('accountSettings.email')}
                    placeholder={t('accountSettings.emailPlaceholder')}
                    value={form.data.email}
                    onChange={(event) =>
                        form.setField('email', event.currentTarget.value)
                    }
                    error={form.errors.email}
                    required
                />

                <TextField
                    label={t('accountSettings.phone')}
                    placeholder={t('accountSettings.phonePlaceholder')}
                    value={form.data.phone}
                    onChange={(event) =>
                        form.setField('phone', event.currentTarget.value)
                    }
                    error={form.errors.phone}
                />
            </AppStack>
        </SectionCard>
    );
}

const AccountProfileSection = memo(AccountProfileSectionComponent);

export default AccountProfileSection;
