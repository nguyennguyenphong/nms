import { router, useForm } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import type {
    EmailSubscriberItem,
    EmailSubscriberUrls,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import AppText from '@/shared/ui/typography/AppText';

interface EmailSubscriberDeleteProps {
    item: EmailSubscriberItem;
    urls: EmailSubscriberUrls & { delete: string };
}

export default function EmailSubscriberDelete({
    item,
    urls,
}: EmailSubscriberDeleteProps) {
    const { t } = useTranslation();
    const form = useForm({});

    function handleDelete(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.delete(urls.delete, { preserveScroll: true });
    }

    return (
        <AdminLayout title={t('pageHeader.emailSubscriberDeleteTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.emailSubscriberDeleteTitle')}
                    description={t('pageHeader.emailSubscriberDeleteDescription', {
                        name: item.email,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.emailSubscribers'),
                            href: urls.index,
                        },
                        { label: item.email, href: item.detail_url },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.email}
                    description={item.name || undefined}
                >
                    <form onSubmit={handleDelete}>
                        <AppStack>
                            <AppText size="sm" c="dimmed">
                                {t('pageHeader.emailSubscriberDeleteDescription', {
                                    name: item.email,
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
