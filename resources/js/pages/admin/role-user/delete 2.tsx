import { router, useForm } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface RoleUserDeleteProps {
    item: RoleUserItem;
    urls: {
        list: string;
        show: string;
        delete: string;
    };
}

export default function RoleUserDelete({ item, urls }: RoleUserDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});
    const displayLabel = `${item.user_name ?? item.user_id} - ${item.role_name ?? item.role_id}`;

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.roleUserDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleUserDeleteTitle')}
                    description={t('pageHeader.roleUserDeleteDescription', {
                        name: displayLabel,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.roleUsers'),
                            href: urls.list,
                        },
                        { label: displayLabel, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.user_name || String(item.user_id)}
                    description={item.role_name || String(item.role_id)}
                >
                    <form onSubmit={handleDelete}>
                        <Stack gap="md">
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.roleUserDeleteDescription', {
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
