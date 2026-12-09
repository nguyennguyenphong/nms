import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    GalleryCategory,
    GalleryCategoryUrls,
    RelatedSummaryItem,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface GalleryCategoryDeleteProps {
    item: GalleryCategory;
    children: RelatedSummaryItem[];
    galleries: RelatedSummaryItem[];
    urls: GalleryCategoryUrls & { delete: string };
}

export default function GalleryCategoryDelete({
    item,
    children,
    galleries,
    urls,
}: GalleryCategoryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout
            title={t('pageHeader.templeGalleryCategoryTitle', {
                name: item.gallery_category_name,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeGalleryCategoryDeleteTitle', {
                        name: item.gallery_category_name,
                    })}
                    description={t('pageHeader.templeGalleryCategoryDeleteDescription', {
                        name: item.gallery_category_name,
                    })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.galleryCategories'),
                            href: urls.index,
                        },
                        { label: item.gallery_category_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.templeGalleryCategoryDeleteTitle', {
                                name: item.gallery_category_name,
                            })}
                        >
                            {t('pageHeader.templeGalleryCategoryDeleteDescription', {
                                name: item.gallery_category_name,
                            })}
                        </FeedbackAlert>

                        {children.length > 0 && (
                            <div>
                                <AppText fw={600} mb="xs">
                                    {t('templeGalleryCategory.templeGalleryCategoryDeleteChildren', {
                                        name: item.gallery_category_name,
                                    })}{' '}
                                    ({children.length})
                                </AppText>
                                <List withPadding>
                                    {children.map((child) => (
                                        <List.Item key={child.id}>{child.title}</List.Item>
                                    ))}
                                </List>
                            </div>
                        )}

                        <div>
                            <AppText fw={600} mb="xs">
                                {t('templeGalleryCategory.templeGalleryCategoryDeleteGalleries', {
                                    name: item.gallery_category_name,
                                })}{' '}
                                ({galleries.length})
                            </AppText>
                            {galleries.length > 0 ? (
                                <List withPadding>
                                    {galleries.map((gallery) => (
                                        <List.Item key={gallery.id}>{gallery.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">
                                    {t('templeGalleryCategory.templeGalleryCategoryDeleteEmpty', {
                                        name: item.gallery_category_name,
                                    })}
                                </AppText>
                            )}
                        </div>
                    </Stack>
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
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', {
                    name: item.gallery_category_name,
                })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeCategory}
            />
        </AdminLayout>
    );
}
