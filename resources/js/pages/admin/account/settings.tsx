import { router, useForm } from '@inertiajs/react';
import { Group, Paper, Text } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppGrid, AppStack, SectionCard } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import ImageUploadField from '@/shared/ui/forms/ImageUploadField';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface AccountSettingsProps {
    account: {
        username: string;
        email: string;
        phone: string | null;
        user_avatar: string | null;
        last_login_at: string | null;
        last_login_ip: string | null;
    };
    urls: {
        dashboard: string;
        security: string;
        update: string;
    };
}

interface AccountSettingsFormData {
    _method: 'put';
    username: string;
    email: string;
    phone: string;
    user_avatar: File | string | null;
    remove_avatar: boolean;
}

export default function AccountSettings({
    account,
    urls,
}: AccountSettingsProps) {
    const { t } = useTranslation();

    const form = useForm<AccountSettingsFormData>({
        _method: 'put',
        username: account.username,
        email: account.email,
        phone: account.phone ?? '',
        user_avatar: account.user_avatar,
        remove_avatar: false,
    });

    function handleSubmit(event: SyntheticEvent) {
        event.preventDefault();

        form.transform((data) => ({
            _method: data._method,
            username: data.username,
            email: data.email,
            phone: data.phone,
            remove_avatar: data.remove_avatar,
            ...(data.user_avatar instanceof File
                ? { user_avatar: data.user_avatar }
                : {}),
        }));

        form.post(urls.update, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                form.setData('remove_avatar', false);
            },
        });
    }

    return (
        <AdminLayout title={t('pageHeader.accountSettingsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.accountSettingsTitle')}
                    description={t('pageHeader.accountSettingsDescription')}
                    breadcrumbs={[
                        {
                            label: t('pageHeader.breadcrumbs.dashboard'),
                            href: urls.dashboard,
                        },
                        { label: t('pageHeader.breadcrumbs.accountSettings') },
                    ]}
                    actions={
                        <AppButton
                            variant="default"
                            leftSection={<Icon name="shieldCheck" size={16} />}
                            onClick={() => router.visit(urls.security)}
                        >
                            {t('layout.header.security')}
                        </AppButton>
                    }
                />

                <form onSubmit={handleSubmit}>
                    <AppGrid>
                        <AppGrid.Col span={{ base: 12, lg: 6 }}>
                            <SectionCard
                                title={t('cards.accountProfileTitle')}
                                description={t(
                                    'cards.accountProfileDescription',
                                )}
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

                                <Group justify="flex-end" mt="xs">
                                    <AppButton
                                        type="submit"
                                        loading={form.processing}
                                    >
                                        {t('accountSettings.saveProfile')}
                                    </AppButton>
                                </Group>
                            </AppStack>
                        </SectionCard>
                        </AppGrid.Col>

                        <AppGrid.Col span={{ base: 12, lg: 6 }}>
                            <SectionCard
                                title={t('cards.accountAvatarTitle')}
                                description={t(
                                    'cards.accountAvatarDescription',
                                )}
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
                </form>
            </AppStack>
        </AdminLayout>
    );
}
