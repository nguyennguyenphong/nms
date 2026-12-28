import type { InertiaFormProps } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { memo, useMemo } from 'react';

import {
    ACCOUNT_AVATAR_MAX_SIZE_BYTES,
    ACCOUNT_AVATAR_PREVIEW_HEIGHT,
} from '@/features/admin/account/constants';
import type {
    AccountSettingsData,
    AccountSettingsFormData,
    AccountSettingsUrls,
} from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppAvatar,
    AppGrid,
    AppGroup,
    AppPaper,
    AppStack,
    AppText,
    ImageUploadField,
    SectionCard,
    TextField,
} from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import { Icon } from '@/shared/ui/icons/Icon';

interface AccountSettingsFormProps {
    account: AccountSettingsData;
    urls: AccountSettingsUrls;
    form: InertiaFormProps<AccountSettingsFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

function AccountSettingsFormComponent({
    account,
    urls,
    form,
    onSubmit,
}: AccountSettingsFormProps) {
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
        <form onSubmit={onSubmit}>
            <AppStack gap="lg">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, lg: 6 }}>
                        <SectionCard
                            title={t('cards.accountProfileTitle')}
                            description={t('cards.accountProfileDescription')}
                        >
                            <AppStack gap="md">
                                <AppPaper p="sm">
                                    <AppGroup gap="sm" wrap="nowrap">
                                        <AppAvatar
                                            src={avatarPreviewSrc}
                                            size={44}
                                        >
                                            {initials}
                                        </AppAvatar>
                                        <AppStack gap={2} miw={0}>
                                            <AppText
                                                size="sm"
                                                fw={600}
                                                truncate
                                            >
                                                {form.data.username ||
                                                    account.username}
                                            </AppText>
                                            <AppText
                                                size="xs"
                                                c="dimmed"
                                                truncate
                                            >
                                                {form.data.email ||
                                                    account.email}
                                            </AppText>
                                        </AppStack>
                                    </AppGroup>
                                </AppPaper>

                                <TextField
                                    label={t('accountSettings.username')}
                                    placeholder={t(
                                        'accountSettings.usernamePlaceholder',
                                    )}
                                    value={form.data.username}
                                    onChange={(event) =>
                                        form.setData(
                                            'username',
                                            event.currentTarget.value,
                                        )
                                    }
                                    error={form.errors.username}
                                    required
                                />

                                <TextField
                                    type="email"
                                    label={t('accountSettings.email')}
                                    placeholder={t(
                                        'accountSettings.emailPlaceholder',
                                    )}
                                    value={form.data.email}
                                    onChange={(event) =>
                                        form.setData(
                                            'email',
                                            event.currentTarget.value,
                                        )
                                    }
                                    error={form.errors.email}
                                    required
                                />

                                <TextField
                                    label={t('accountSettings.phone')}
                                    placeholder={t(
                                        'accountSettings.phonePlaceholder',
                                    )}
                                    value={form.data.phone}
                                    onChange={(event) =>
                                        form.setData(
                                            'phone',
                                            event.currentTarget.value,
                                        )
                                    }
                                    error={form.errors.phone}
                                />
                            </AppStack>
                        </SectionCard>
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, lg: 6 }}>
                        <SectionCard
                            title={t('cards.accountAvatarTitle')}
                            description={t('cards.accountAvatarDescription')}
                        >
                            <AppStack gap="md">
                                <ImageUploadField
                                    value={form.data.user_avatar}
                                    label={t('accountSettings.avatar')}
                                    description={t(
                                        'accountSettings.avatarDescription',
                                    )}
                                    error={form.errors.user_avatar}
                                    maxSize={ACCOUNT_AVATAR_MAX_SIZE_BYTES}
                                    previewHeight={ACCOUNT_AVATAR_PREVIEW_HEIGHT}
                                    onChange={(file) => {
                                        form.setData('user_avatar', file);
                                        if (file) {
                                            form.setData('remove_avatar', false);
                                        }
                                    }}
                                    onRemoveExisting={() => {
                                        form.setData('user_avatar', null);
                                        form.setData('remove_avatar', true);
                                    }}
                                />

                                <AppPaper p="sm">
                                    <AppStack gap="xs">
                                        <AppGroup justify="space-between">
                                            <AppGroup gap={6}>
                                                <Icon name="clock" size={14} />
                                                <AppText size="sm" c="dimmed">
                                                    {t(
                                                        'accountSettings.lastLoginAt',
                                                    )}
                                                </AppText>
                                            </AppGroup>
                                            <AppText size="sm" fw={500}>
                                                {account.last_login_at ??
                                                    t(
                                                        'accountSettings.noValue',
                                                    )}
                                            </AppText>
                                        </AppGroup>
                                        <AppGroup justify="space-between">
                                            <AppGroup gap={6}>
                                                <Icon
                                                    name="shieldCheck"
                                                    size={14}
                                                />
                                                <AppText size="sm" c="dimmed">
                                                    {t(
                                                        'accountSettings.lastLoginIp',
                                                    )}
                                                </AppText>
                                            </AppGroup>
                                            <AppText size="sm" fw={500}>
                                                {account.last_login_ip ??
                                                    t(
                                                        'accountSettings.noValue',
                                                    )}
                                            </AppText>
                                        </AppGroup>
                                    </AppStack>
                                </AppPaper>
                            </AppStack>
                        </SectionCard>
                    </AppGrid.Col>
                </AppGrid>

                <AppActions
                    back={{
                        href: urls.dashboard,
                        label: t('pageHeader.breadcrumbs.dashboard'),
                    }}
                    save={{
                        loading: form.processing,
                        label: t('accountSettings.saveProfile'),
                    }}
                    delete={false}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}

const AccountSettingsForm = memo(AccountSettingsFormComponent);

export default AccountSettingsForm;
