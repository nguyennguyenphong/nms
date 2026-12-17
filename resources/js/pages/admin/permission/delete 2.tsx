import { router, useForm } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type { PermissionItem } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface PermissionDeleteProps {
    item: PermissionItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function PermissionDelete({ item, urls }: PermissionDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.permissionDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionDeleteTitle')}
                    description={t('pageHeader.permissionDeleteDescription', {
                        name: item.permission_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissions'),
                            href: urls.list,
                        },
                        { label: item.permission_name, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.permission_name}
                    description={`${item.resource}.${item.action}`}
                >
                    <form onSubmit={handleDelete}>
                        <Stack gap="md">
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.permissionDeleteDescription', {
                                    name: item.permission_name,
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
