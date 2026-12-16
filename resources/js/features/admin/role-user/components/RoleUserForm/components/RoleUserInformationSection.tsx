import { Grid, Paper, SimpleGrid, Text } from '@mantine/core';

import type {
    RoleUserFormChange,
    RoleUserFormData,
} from '@/features/admin/role-user/components/RoleUserForm/types';
import type { RoleUserItem, SelectOption } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RoleUserInformationSectionProps {
    item?: RoleUserItem | null;
    users: SelectOption[];
    roles: SelectOption[];
    value: RoleUserFormData;
    errors: Partial<Record<keyof RoleUserFormData, string>>;
    onChange: RoleUserFormChange;
}

export default function RoleUserInformationSection({
    item,
    users,
    roles,
    value,
    errors,
    onChange,
}: RoleUserInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.roleUserInformation')}
            description={t('cards.roleUserInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        label={t('roleUser.user')}
                        placeholder={t('roleUser.userPlaceholder')}
                        data={users}
                        value={value.user_id || null}
                        error={errors.user_id}
                        onChange={(nextValue) => onChange('user_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        label={t('roleUser.role')}
                        placeholder={t('roleUser.rolePlaceholder')}
                        data={roles}
                        value={value.role_id || null}
                        error={errors.role_id}
                        onChange={(nextValue) => onChange('role_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <SwitchField
                        label={t('roleUser.isActive')}
                        checked={value.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                {item ? (
                    <Grid.Col span={12}>
                        <Paper withBorder p="md" radius="md">
                            <SimpleGrid cols={{ base: 1, sm: 2, md: 4 }} spacing="md">
                                <div>
                                    <Text size="xs" c="dimmed">
                                        {t('roleUser.table.assignedAt')}
                                    </Text>
                                    <Text size="sm" fw={500}>
                                        {item.assigned_at || '—'}
                                    </Text>
                                </div>
                                <div>
                                    <Text size="xs" c="dimmed">
                                        {t('roleUser.table.assignedBy')}
                                    </Text>
                                    <Text size="sm" fw={500}>
                                        {item.assigned_by_name || '—'}
                                    </Text>
                                </div>
                                <div>
                                    <Text size="xs" c="dimmed">
                                        {t('roleUser.table.revokedAt')}
                                    </Text>
                                    <Text size="sm" fw={500}>
                                        {item.revoked_at || '—'}
                                    </Text>
                                </div>
                                <div>
                                    <Text size="xs" c="dimmed">
                                        {t('roleUser.table.revokedBy')}
                                    </Text>
                                    <Text size="sm" fw={500}>
                                        {item.revoked_by_name || '—'}
                                    </Text>
                                </div>
                            </SimpleGrid>
                        </Paper>
                    </Grid.Col>
                ) : null}
            </Grid>
        </SectionCard>
    );
}
