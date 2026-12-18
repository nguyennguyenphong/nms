import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface PageDeleteProps {
    item: PageItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function PageDelete({
    item,
    urls,
}: PageDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function handleDelete() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.pagesDeleteTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.pagesDeleteTitle')}
                    description={t('pageHeader.pagesDeleteDescription', {
                        name: item.title,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.pages'),
                            href: urls.index,
                        },
                        { label: item.title, href: urls.show },
                        { label: t('actions.delete') },
                    ]}
                />

                <SectionCard
                    title={item.title}
                    description={`/${item.slug}`}
                >
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('pageHeader.pagesDeleteTitle')}
                    >
                        {t('pageHeader.pagesDeleteDescription', {
                            name: item.title,
                        })}
                    </FeedbackAlert>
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
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                onClose={() => setConfirmOpened(false)}
                onConfirm={handleDelete}
                title={t('pageHeader.pagesDeleteTitle')}
                message={t('pageHeader.pagesDeleteDescription', {
                    name: item.title,
                })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
            />
        </AdminLayout>
    );
}
