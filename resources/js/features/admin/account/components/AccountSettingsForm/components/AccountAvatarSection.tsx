import { memo } from 'react';

import {
    ACCOUNT_AVATAR_MAX_SIZE_BYTES,
    ACCOUNT_AVATAR_PREVIEW_HEIGHT,
} from '@/features/admin/account/constants';
import type {
    AccountSettingsData,
    AccountSettingsFormData,
} from '@/features/admin/account/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import {
    AppGroup,
    AppPaper,
    AppStack,
    AppText,
    ImageUploadField,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface AccountAvatarSectionProps {
    account: AccountSettingsData;
    form: ValidatedInertiaFormReturn<AccountSettingsFormData>;
}

function AccountAvatarSectionComponent({
    account,
    form,
}: AccountAvatarSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.accountAvatarTitle')}
            description={t('cards.accountAvatarDescription')}
        >
            <AppStack gap="md">
                <ImageUploadField
                    value={form.data.user_avatar}
                    label={t('accountSettings.avatar')}
                    description={t('accountSettings.avatarDescription')}
                    error={form.errors.user_avatar}
                    maxSize={ACCOUNT_AVATAR_MAX_SIZE_BYTES}
                    previewHeight={ACCOUNT_AVATAR_PREVIEW_HEIGHT}
                    onChange={(file) => {
                        form.setField('user_avatar', file);
                        if (file) {
                            form.setField('remove_avatar', false);
                        }
                    }}
                    onRemoveExisting={() => {
                        form.setField('user_avatar', null);
                        form.setField('remove_avatar', true);
                    }}
                />

                <AppPaper p="sm">
                    <AppStack gap="xs">
                        <AppGroup justify="space-between">
                            <AppGroup gap={6}>
                                <Icon name="clock" size={14} />
                                <AppText size="sm" c="dimmed">
                                    {t('accountSettings.lastLoginAt')}
                                </AppText>
                            </AppGroup>
                            <AppText size="sm" fw={500}>
                                {account.last_login_at ??
                                    t('accountSettings.noValue')}
                            </AppText>
                        </AppGroup>
                        <AppGroup justify="space-between">
                            <AppGroup gap={6}>
                                <Icon name="shieldCheck" size={14} />
                                <AppText size="sm" c="dimmed">
                                    {t('accountSettings.lastLoginIp')}
                                </AppText>
                            </AppGroup>
                            <AppText size="sm" fw={500}>
                                {account.last_login_ip ??
                                    t('accountSettings.noValue')}
                            </AppText>
                        </AppGroup>
                    </AppStack>
                </AppPaper>
            </AppStack>
        </SectionCard>
    );
}

const AccountAvatarSection = memo(AccountAvatarSectionComponent);

export default AccountAvatarSection;
