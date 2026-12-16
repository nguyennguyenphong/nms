import { router, useForm } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type { UserItem, UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface UserDeleteProps {
    item: UserItem;
    urls: UserUrls & { detail: string; delete: string };
}

export default function UserDelete({ item, urls }: UserDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.userDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.userDeleteTitle')}
                    description={t('pageHeader.userDeleteDescription', {
                        name: item.username,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.users'),
                            href: urls.index,
                        },
                        { label: item.username, href: urls.detail },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard title={item.username} description={item.email}>
                    <form onSubmit={handleDelete}>
                        <Stack gap="md">
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.userDeleteDescription', {
                                    name: item.username,
                                })}
                            </AppText>

                            <Group justify="flex-end" gap="sm">
                                <AppButton
                                    variant="default"
                                    disabled={form.processing}
                                    onClick={() => router.visit(urls.detail)}
                                >
                                    {t('actions.cancel')}
                                </AppButton>
                                <AppButton
                                    type="submit"
                                    color="red"
                                    leftSection={<Icon name="trash" size={16} />}
                                    loading={form.processing}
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
