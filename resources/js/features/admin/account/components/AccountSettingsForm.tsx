import type { InertiaFormProps } from '@inertiajs/react';
import { Group, Paper, Text } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type {
    AccountSettingsData,
    AccountSettingsFormData,
    AccountSettingsUrls,
} from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, AppStack, SectionCard } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import ImageUploadField from '@/shared/ui/forms/ImageUploadField';
import TextField from '@/shared/ui/forms/TextField';

interface AccountSettingsFormProps {
    account: AccountSettingsData;
    urls: AccountSettingsUrls;
    form: InertiaFormProps<AccountSettingsFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

export default function AccountSettingsForm({
    account,
    urls,
    form,
    onSubmit,
}: AccountSettingsFormProps) {
    const { t } = useTranslation();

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
                                    maxSize={2 * 1024 * 1024}
                                    previewHeight={160}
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

                                <Paper withBorder p="sm" radius="md">
                                    <AppStack gap={4}>
                                        <Group justify="space-between">
                                            <Text size="sm" c="dimmed">
                                                {t(
                                                    'accountSettings.lastLoginAt',
                                                )}
                                            </Text>
                                            <Text size="sm" fw={500}>
                                                {account.last_login_at ??
                                                    t(
                                                        'accountSettings.noValue',
                                                    )}
                                            </Text>
                                        </Group>
                                        <Group justify="space-between">
                                            <Text size="sm" c="dimmed">
                                                {t(
                                                    'accountSettings.lastLoginIp',
                                                )}
                                            </Text>
                                            <Text size="sm" fw={500}>
                                                {account.last_login_ip ??
                                                    t(
                                                        'accountSettings.noValue',
                                                    )}
                                            </Text>
                                        </Group>
                                    </AppStack>
                                </Paper>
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
