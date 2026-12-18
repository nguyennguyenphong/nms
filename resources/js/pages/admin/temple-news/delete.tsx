import { useForm } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import { useState } from 'react';

import type { TempleNews, TempleNewsUrls } from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface TempleNewsDeleteProps {
    item: TempleNews;
    urls: TempleNewsUrls & { delete: string };
}

export default function TempleNewsDelete({ item, urls }: TempleNewsDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeNews() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={item.title}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.deleteNewsTitle')}
                    description={t('pageHeader.deleteNewsDescription', { name: item.title })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNews'), href: urls.index },
                        { label: item.title },
                    ]}
                />

                <SectionCard>
                    <AppStack gap="sm">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.deleteNewsTitle')}
                        >
                            {t('pageHeader.deleteNewsDescription', { name: item.title })}
                        </FeedbackAlert>
                        <AppText size="sm" c="dimmed">
                            {t('templeNews.newsTitle')}: <strong>{item.title}</strong>
                        </AppText>
                        {item.category_name && (
                            <AppText size="sm" c="dimmed">
                                {t('templeNews.newsCategory')}: {item.category_name}
                            </AppText>
                        )}
                    </AppStack>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: item.title })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeNews}
            />
        </AdminLayout>
    );
}
