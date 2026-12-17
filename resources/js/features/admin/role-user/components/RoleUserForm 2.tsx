import { router, useForm } from '@inertiajs/react';
import { Grid, Paper, Stack, Text } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type {
    RoleUserFormData,
    RoleUserItem,
    SelectOption,
} from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RoleUserFormProps {
    item?: RoleUserItem | null;
    users: SelectOption[];
    roles: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}

export default function RoleUserForm({
    item,
    users,
    roles,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: RoleUserFormProps) {
    const { t } = useTranslation();
    const isUpdate = Boolean(item);

    const form = useForm<RoleUserFormData>({
        user_id: item ? String(item.user_id) : '',
        role_id: item ? String(item.role_id) : '',
        is_active: item?.is_active ?? true,
    });

    const handleSubmit = (event: SyntheticEvent<HTMLFormElement>) => {
        event.preventDefault();
        if (isUpdate) {
            form.put(actionUrl, { preserveScroll: true });
        } else {
            form.post(actionUrl, { preserveScroll: true });
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <Stack gap="md">
                <SectionCard
                    title={t('cards.roleUserInformation')}
                    description={t('cards.roleUserInformationDescription')}
                >
                    <Stack gap="md">
                        <Grid>
                            <Grid.Col span={{ base: 12, md: 5 }}>
                                <SelectField
                                    required
                                    label={t('roleUser.user')}
                                    placeholder={t('roleUser.userPlaceholder')}
                                    data={users}
                                    value={form.data.user_id || null}
                                    error={form.errors.user_id}
                                    onChange={(nextValue: string | null) =>
                                        form.setData('user_id', nextValue ?? '')
                                    }
                                    searchable
                                    clearable
                                />
                            </Grid.Col>

                            <Grid.Col span={{ base: 12, md: 5 }}>
                                <SelectField
                                    required
                                    label={t('roleUser.role')}
                                    placeholder={t('roleUser.rolePlaceholder')}
                                    data={roles}
                                    value={form.data.role_id || null}
                                    error={form.errors.role_id}
                                    onChange={(nextValue: string | null) =>
                                        form.setData('role_id', nextValue ?? '')
                                    }
                                    searchable
                                    clearable
                                />
                            </Grid.Col>

                            <Grid.Col span={{ base: 12, md: 2 }}>
                                <SwitchField
                                    label={t('roleUser.isActive')}
                                    checked={form.data.is_active}
                                    error={form.errors.is_active}
                                    onChange={(event) =>
                                        form.setData(
                                            'is_active',
                                            event.currentTarget.checked,
                                        )
                                    }
                                />
                            </Grid.Col>
                        </Grid>

                        {item && (
                            <Paper withBorder p="md" radius="md">
                                <Grid>
                                    <Grid.Col span={{ base: 12, md: 3 }}>
                                        <Text size="xs" c="dimmed">
                                            {t('roleUser.table.assignedAt')}
                                        </Text>
                                        <Text size="sm" fw={500} mt={4}>
                                            {item.assigned_at || '—'}
                                        </Text>
                                    </Grid.Col>
                                    <Grid.Col span={{ base: 12, md: 3 }}>
                                        <Text size="xs" c="dimmed">
                                            {t('roleUser.table.assignedBy')}
                                        </Text>
                                        <Text size="sm" fw={500} mt={4}>
                                            {item.assigned_by_name || '—'}
                                        </Text>
                                    </Grid.Col>
                                    <Grid.Col span={{ base: 12, md: 3 }}>
                                        <Text size="xs" c="dimmed">
                                            {t('roleUser.table.revokedAt')}
                                        </Text>
                                        <Text size="sm" fw={500} mt={4}>
                                            {item.revoked_at || '—'}
                                        </Text>
                                    </Grid.Col>
                                    <Grid.Col span={{ base: 12, md: 3 }}>
                                        <Text size="xs" c="dimmed">
                                            {t('roleUser.table.revokedBy')}
                                        </Text>
                                        <Text size="sm" fw={500} mt={4}>
                                            {item.revoked_by_name || '—'}
                                        </Text>
                                    </Grid.Col>
                                </Grid>
                            </Paper>
                        )}
                    </Stack>
                </SectionCard>

                <AppActions
                    back={{
                        label: t('actions.cancel'),
                        onClick: () => router.visit(cancelUrl),
                    }}
                    delete={
                        deleteConfirmationUrl
                            ? {
                                  label: t('actions.delete'),
                                  onClick: () => router.visit(deleteConfirmationUrl),
                              }
                            : false
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
