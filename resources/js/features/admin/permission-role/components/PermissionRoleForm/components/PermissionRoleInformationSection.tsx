import { Grid } from '@mantine/core';
import { useEffect, useRef, useState } from 'react';

import type {
    PermissionRoleFormChange,
    PermissionRoleFormData,
} from '@/features/admin/permission-role/components/PermissionRoleForm/types';
import type { SelectOption } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PermissionRoleInformationSectionProps {
    permissionRoleId?: number;
    isProtectedLockout?: boolean;
    roles: SelectOption[];
    permissions: SelectOption[];
    searchPermissionsUrl?: string;
    value: PermissionRoleFormData;
    errors: Partial<Record<keyof PermissionRoleFormData, string>>;
    onChange: PermissionRoleFormChange;
}

export default function PermissionRoleInformationSection({
    permissionRoleId,
    isProtectedLockout = false,
    roles,
    permissions,
    searchPermissionsUrl,
    value,
    errors,
    onChange,
}: PermissionRoleInformationSectionProps) {
    const { t } = useTranslation();
    const [remotePermissions, setRemotePermissions] = useState<SelectOption[] | null>(
        null,
    );
    const [permissionSearch, setPermissionSearch] = useState('');
    const [loadingPermissions, setLoadingPermissions] = useState(false);
    const abortRef = useRef<AbortController | null>(null);
    const hasSearchedRef = useRef(false);
    const prevRoleIdRef = useRef(value.role_id);

    const permissionOptions = remotePermissions ?? permissions;

    useEffect(() => {
        if (!searchPermissionsUrl) {
            return;
        }

        const roleChanged = prevRoleIdRef.current !== value.role_id;
        prevRoleIdRef.current = value.role_id;

        const trimmed = permissionSearch.trim();
        if (trimmed === '' && !hasSearchedRef.current && !roleChanged) {
            return;
        }

        hasSearchedRef.current = true;

        const timer = window.setTimeout(async () => {
            abortRef.current?.abort();
            const controller = new AbortController();
            abortRef.current = controller;
            setLoadingPermissions(true);

            try {
                const url = new URL(searchPermissionsUrl, window.location.origin);
                if (trimmed !== '') {
                    url.searchParams.set('search', trimmed);
                }
                if (value.role_id) {
                    url.searchParams.set('roleId', value.role_id);
                }
                if (permissionRoleId) {
                    url.searchParams.set('excludeId', String(permissionRoleId));
                }
                if (value.permission_id) {
                    url.searchParams.set('selectedPermissionId', value.permission_id);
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

                setRemotePermissions((prev) => {
                    const source = prev ?? permissions;
                    const selected = value.permission_id
                        ? source.find((option) => option.value === value.permission_id)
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
                    console.error('Failed to search permissions:', error);
                }
            } finally {
                if (abortRef.current === controller) {
                    setLoadingPermissions(false);
                }
            }
        }, roleChanged ? 0 : 300);

        return () => {
            window.clearTimeout(timer);
        };
    }, [
        permissionSearch,
        searchPermissionsUrl,
        permissions,
        value.permission_id,
        value.role_id,
        permissionRoleId,
    ]);

    return (
        <SectionCard
            title={t('cards.permissionRoleInformation')}
            description={t('cards.permissionRoleInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        disabled={isProtectedLockout}
                        label={t('permissionRole.role')}
                        placeholder={t('permissionRole.rolePlaceholder')}
                        data={roles}
                        value={value.role_id || null}
                        error={errors.role_id}
                        onChange={(nextValue) => onChange('role_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 8 }}>
                    <AppCombobox
                        required
                        searchable
                        clearable={!isProtectedLockout}
                        disabled={isProtectedLockout}
                        label={t('permissionRole.permission')}
                        placeholder={t('permissionRole.permissionPlaceholder')}
                        data={permissionOptions}
                        value={value.permission_id || null}
                        error={errors.permission_id}
                        loading={loadingPermissions}
                        searchValue={permissionSearch}
                        onSearchChange={setPermissionSearch}
                        onChange={(nextValue) =>
                            onChange('permission_id', nextValue ?? '')
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <SwitchField
                        label={t('permissionRole.isActive')}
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
                            {t('permissionRole.messages.protectedPermissionNotice')}
                        </FeedbackAlert>
                    </Grid.Col>
                ) : null}

                <Grid.Col span={12}>
                    <FeedbackAlert
                        color="blue"
                        icon={<Icon name="infoCircle" size={18} />}
                        title={t('permissionRole.revokeHintTitle')}
                    >
                        {t('permissionRole.revokeHint')}
                    </FeedbackAlert>
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
