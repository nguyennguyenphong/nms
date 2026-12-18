import { router, useForm } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import type { TempleAbbotItem, TempleAbbotUrls } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface TempleAbbotDeleteProps {
    item: TempleAbbotItem;
    urls: TempleAbbotUrls & { delete: string };
}

export default function TempleAbbotDelete({ item, urls }: TempleAbbotDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.templeAbbotDeleteTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeAbbotDeleteTitle')}
                    description={t('pageHeader.templeAbbotDeleteDescription', {
                        name: item.dharma_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeAbbots'), href: urls.index },
                        { label: item.dharma_name, href: item.detail_url },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.dharma_name}
                    description={item.full_name || item.tenure || undefined}
                >
                    <form onSubmit={handleDelete}>
                        <AppStack>
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.templeAbbotDeleteDescription', {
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
