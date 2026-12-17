import { Box, Grid, Group, Image, Stack, Text } from '@mantine/core';
import { useEffect, useMemo } from 'react';

import type {
    UserFormChange,
    UserFormData,
} from '@/features/admin/user/components/UserForm/types';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import AppDropzone, { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';
import PasswordField from '@/shared/ui/forms/PasswordField';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface UserInformationSectionProps {
    value: UserFormData;
    errors: Partial<Record<keyof UserFormData, string>>;
    isUpdate: boolean;
    onChange: UserFormChange;
}

function useImagePreviewUrl(fileOrPath: File | string | null, removed: boolean): string | null {
    const objectUrl = useMemo(
        () => (fileOrPath instanceof File ? URL.createObjectURL(fileOrPath) : null),
        [fileOrPath],
    );

    useEffect(() => {
        return () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }
        };
    }, [objectUrl]);

    if (removed) {
        return null;
    }

    if (objectUrl) {
        return objectUrl;
    }

    if (typeof fileOrPath === 'string' && fileOrPath !== '') {
        return fileOrPath.startsWith('http') || fileOrPath.startsWith('/')
            ? fileOrPath
            : `/storage/${fileOrPath}`;
    }

    return null;
}

export default function UserInformationSection({
    value,
    errors,
    isUpdate,
    onChange,
}: UserInformationSectionProps) {
    const { t } = useTranslation();
    const avatarPreview = useImagePreviewUrl(value.user_avatar, value.remove_user_avatar);
    const qrPreview = useImagePreviewUrl(value.image_qr, value.remove_image_qr);

    return (
        <SectionCard
            title={t('cards.userInformation')}
            description={t('cards.userInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        label={t('user.username')}
                        placeholder={t('user.usernamePlaceholder')}
                        value={value.username}
                        error={errors.username}
                        onChange={(event) =>
                            onChange('username', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        type="email"
                        label={t('user.email')}
                        placeholder={t('user.emailPlaceholder')}
                        value={value.email}
                        error={errors.email}
                        onChange={(event) =>
                            onChange('email', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('user.phone')}
                        placeholder={t('user.phonePlaceholder')}
                        value={value.phone}
                        error={errors.phone}
                        onChange={(event) =>
                            onChange('phone', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <PasswordField
                        required={!isUpdate}
                        disabled={isUpdate}
                        label={t('user.password')}
                        placeholder={
                            isUpdate
                                ? t('user.passwordUpdatePlaceholder')
                                : t('user.passwordPlaceholder')
                        }
                        value={value.password}
                        error={errors.password}
                        onChange={(event) =>
                            onChange('password', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <Stack gap="sm">
                        <AppDropzone
                            value={value.user_avatar instanceof File ? [value.user_avatar] : []}
                            onChange={(files) => {
                                const nextFile = files[0] ?? null;
                                onChange('user_avatar', nextFile);
                                if (nextFile) {
                                    onChange('remove_user_avatar', false);
                                }
                            }}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={2 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={2 * 1024 * 1024}
                            multiple={false}
                            label={t('user.userAvatar')}
                            error={errors.user_avatar}
                            showFileList={false}
                        />

                        {avatarPreview && (
                            <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                <Image
                                    src={avatarPreview}
                                    alt={t('user.userAvatar')}
                                    radius="md"
                                    h={140}
                                    w="100%"
                                    fit="contain"
                                />
                                <Group justify="space-between" align="center" mt="xs" px={4}>
                                    <Text size="xs" c="dimmed" truncate className="max-w-[70%]">
                                        {value.user_avatar instanceof File
                                            ? value.user_avatar.name
                                            : String(value.user_avatar ?? '')}
                                    </Text>
                                    <AppButton
                                        size="xs"
                                        variant="subtle"
                                        color="red"
                                        leftSection={<Icon name="trash" size={14} />}
                                        onClick={() => {
                                            onChange('user_avatar', null);
                                            onChange('remove_user_avatar', true);
                                        }}
                                    >
                                        {t('actions.delete')}
                                    </AppButton>
                                </Group>
                            </Box>
                        )}
                    </Stack>
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <Stack gap="sm">
                        <AppDropzone
                            value={value.image_qr instanceof File ? [value.image_qr] : []}
                            onChange={(files) => {
                                const nextFile = files[0] ?? null;
                                onChange('image_qr', nextFile);
                                if (nextFile) {
                                    onChange('remove_image_qr', false);
                                }
                            }}
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={2 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={2 * 1024 * 1024}
                            multiple={false}
                            label={t('user.imageQr')}
                            description={!isUpdate ? t('user.imageQrAutoHint') : undefined}
                            error={errors.image_qr}
                            showFileList={false}
                        />

                        {qrPreview && (
                            <Box className="relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900">
                                <Image
                                    src={qrPreview}
                                    alt={t('user.imageQr')}
                                    radius="md"
                                    h={140}
                                    w="100%"
                                    fit="contain"
                                />
                                <Group justify="space-between" align="center" mt="xs" px={4}>
                                    <Text size="xs" c="dimmed" truncate className="max-w-[70%]">
                                        {value.image_qr instanceof File
                                            ? value.image_qr.name
                                            : String(value.image_qr ?? '')}
                                    </Text>
                                    <AppButton
                                        size="xs"
                                        variant="subtle"
                                        color="red"
                                        leftSection={<Icon name="trash" size={14} />}
                                        onClick={() => {
                                            onChange('image_qr', null);
                                            onChange('remove_image_qr', true);
                                        }}
                                    >
                                        {t('actions.delete')}
                                    </AppButton>
                                </Group>
                            </Box>
                        )}
                    </Stack>
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
