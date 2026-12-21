import { Grid, Paper, SimpleGrid, Text } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
    RoleUserFormChange,
    RoleUserFormData,
} from '@/features/admin/role-user/components/RoleUserForm/types';
import type { RoleUserItem, SelectOption } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RoleUserInformationSectionProps {
    item?: RoleUserItem | null;
    users: SelectOption[];
    roles: SelectOption[];
    searchUsersUrl?: string;
    value: RoleUserFormData;
    errors: Partial<Record<keyof RoleUserFormData, string>>;
    onChange: RoleUserFormChange;
}

export default function RoleUserInformationSection({
    item,
    users,
    roles,
    searchUsersUrl,
    value,
    errors,
    onChange,
}: RoleUserInformationSectionProps) {
    const { t } = useTranslation();
    const [remoteUsers, setRemoteUsers] = useState<SelectOption[] | null>(null);
    const [userSearch, setUserSearch] = useState('');
    const [loadingUsers, setLoadingUsers] = useState(false);
    const abortRef = useRef<AbortController | null>(null);
    const hasSearchedRef = useRef(false);

    const userOptions = remoteUsers ?? users;
    const isProtectedLockout = Boolean(item?.is_protected_lockout);

    useEffect(() => {
        if (!searchUsersUrl) {
            return;
        }

        const trimmed = userSearch.trim();
        if (trimmed === '' && !hasSearchedRef.current) {
            return;
        }

        hasSearchedRef.current = true;

        const timer = window.setTimeout(async () => {
            abortRef.current?.abort();
            const controller = new AbortController();
            abortRef.current = controller;
            setLoadingUsers(true);

            try {
                const url = new URL(searchUsersUrl, window.location.origin);
                if (trimmed !== '') {
                    url.searchParams.set('search', trimmed);
                }
                if (value.user_id) {
                    url.searchParams.set('selectedUserId', value.user_id);
                }

                const response = await fetch(url.toString(), {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    return;
                }

                const payload = (await response.json()) as { data?: SelectOption[] };
                const fetched = payload.data ?? [];

                setRemoteUsers((prev) => {
                    const source = prev ?? users;
                    const selected = value.user_id
                        ? source.find((option) => option.value === value.user_id)
                        : undefined;

                    if (
                        selected &&
                        !fetched.some((option) => option.value === selected.value)
                    ) {
                        return [selected, ...fetched];
                    }

                    return fetched;
                });
            } catch (error) {
                if ((error as { name?: string }).name !== 'AbortError') {
                    console.error('Failed to search users:', error);
                }
            } finally {
                if (abortRef.current === controller) {
                    setLoadingUsers(false);
                }
            }
        }, 300);

        return () => {
            window.clearTimeout(timer);
        };
    }, [userSearch, searchUsersUrl, users, value.user_id]);

    return (
        <SectionCard
            title={t('cards.roleUserInformation')}
            description={t('cards.roleUserInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        required
                        searchable
                        clearable={!isProtectedLockout}
                        disabled={isProtectedLockout}
                        label={t('roleUser.user')}
                        placeholder={t('roleUser.userPlaceholder')}
                        data={userOptions}
                        value={value.user_id || null}
                        error={errors.user_id}
                        loading={loadingUsers}
                        searchValue={userSearch}
                        onSearchChange={setUserSearch}
                        onChange={(nextValue) => onChange('user_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        disabled={isProtectedLockout}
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
                        checked={isProtectedLockout ? true : value.is_active}
                        disabled={isProtectedLockout}
                        error={errors.is_active}
                        onChange={(event) => {
                            if (!isProtectedLockout) {
                                onChange('is_active', event.currentTarget.checked);
                            }
                        }}
                    />
                </Grid.Col>

                {isProtectedLockout ? (
                    <Grid.Col span={12}>
                        <FeedbackAlert
                            color="yellow"
                            icon={<Icon name="shieldCheck" size={18} />}
                        >
                            {t('roleUser.messages.protectedAssignmentNotice')}
                        </FeedbackAlert>
                    </Grid.Col>
                ) : null}

                <Grid.Col span={12}>
                    <FeedbackAlert
                        color="blue"
                        icon={<Icon name="infoCircle" size={18} />}
                        title={t('roleUser.revokeHintTitle')}
                    >
                        {t('roleUser.revokeHint')}
                    </FeedbackAlert>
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
