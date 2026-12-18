import { router, useForm } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import type { BuddhistItem, BuddhistUrls } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface BuddhistDeleteProps {
    item: BuddhistItem;
    urls: BuddhistUrls & { delete: string };
}

export default function BuddhistDelete({ item, urls }: BuddhistDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.buddhistDeleteTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.buddhistDeleteTitle')}
                    description={t('pageHeader.buddhistDeleteDescription', {
                        name: item.full_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.buddhists'), href: urls.index },
                        { label: item.full_name, href: item.detail_url },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.full_name}
                    description={item.dharma_name || undefined}
                >
                    <form onSubmit={handleDelete}>
                        <AppStack>
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.buddhistDeleteDescription', {
                                    name: item.full_name,
                                })}
                            </AppText>

                            <AppGroup justify="flex-end" gap="sm">
                                <AppButton
                                    variant="default"
                                    onClick={() => router.visit(urls.index)}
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
                            </AppGroup>
                        </AppStack>
                    </form>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
