import { router, useForm } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type { PermissionRoleItem } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface PermissionRoleDeleteProps {
    item: PermissionRoleItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function PermissionRoleDelete({
    item,
    urls,
}: PermissionRoleDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});
    const displayLabel = `${item.role_name ?? item.role_id} - ${item.permission_name ?? item.permission_id}`;

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.permissionRoleDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionRoleDeleteTitle')}
                    description={t('pageHeader.permissionRoleDeleteDescription', {
                        name: displayLabel,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissionRoles'),
                            href: urls.list,
                        },
                        { label: displayLabel, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.role_name || String(item.role_id)}
                    description={item.permission_name || String(item.permission_id)}
                >
                    <form onSubmit={handleDelete}>
                        <Stack gap="md">
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.permissionRoleDeleteDescription', {
                                    name: displayLabel,
                                })}
                            </AppText>

                            <Group justify="flex-end" gap="sm">
                                <AppButton
                                    variant="default"
                                    disabled={form.processing}
                                    onClick={() => router.visit(urls.show)}
                                >
                                    {t('actions.cancel')}
                                </AppButton>
                                <AppButton
                                    type="submit"
                                    color="red"
                                    loading={form.processing}
                                    leftSection={<Icon name="trash" size={16} />}
                                >
                                    {t('actions.delete')}
                                </AppButton>
                            </Group>
                        </Stack>
                    </form>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
