import { router, useForm } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import type { MonasticItem, MonasticUrls } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface MonasticDeleteProps {
    item: MonasticItem;
    urls: MonasticUrls & { delete: string };
}

export default function MonasticDelete({ item, urls }: MonasticDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.monasticDeleteTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.monasticDeleteTitle')}
                    description={t('pageHeader.monasticDeleteDescription', {
                        name: item.dharma_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.monastics'), href: urls.index },
                        { label: item.dharma_name, href: item.detail_url },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.dharma_name}
                    description={item.full_name || item.rank_title || undefined}
                >
                    <form onSubmit={handleDelete}>
                        <AppStack>
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.monasticDeleteDescription', {
                                    name: item.dharma_name,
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
