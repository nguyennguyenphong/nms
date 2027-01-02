import { List, Stack } from '@mantine/core';

import type {
    GalleryCategory,
    GalleryCategoryUrls,
    RelatedSummaryItem,
} from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface GalleryCategoryDeleteProps {
    item: GalleryCategory;
    children: RelatedSummaryItem[];
    galleries: RelatedSummaryItem[];
    urls: GalleryCategoryUrls & { delete: string };
}

export default function DeletePage({
    item,
    children,
    galleries,
    urls,
}: GalleryCategoryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.templeGalleryCategoryTitle', {
                name: item.gallery_category_name,
            })}
            pageTitle={t('pageHeader.templeGalleryCategoryDeleteTitle', {
                name: item.gallery_category_name,
            })}
            pageDescription={t(
                'pageHeader.templeGalleryCategoryDeleteDescription',
                {
                    name: item.gallery_category_name,
                },
            )}
            moduleLabel={t('pageHeader.breadcrumbs.galleryCategories')}
            itemLabel={item.gallery_category_name}
            alertTitle={t('pageHeader.templeGalleryCategoryDeleteTitle', {
                name: item.gallery_category_name,
            })}
            alertMessage={t(
                'pageHeader.templeGalleryCategoryDeleteDescription',
                {
                    name: item.gallery_category_name,
                },
            )}
            confirmTitle={t('overlay.modal.deleteTitle')}
            confirmMessage={t('overlay.modal.deleteMessage', {
                name: item.gallery_category_name,
            })}
            details={
                <Stack gap="md">
                    {children.length > 0 && (
                        <div>
                            <AppText fw={600} mb="xs">
                                {t(
                                    'templeGalleryCategory.templeGalleryCategoryDeleteChildren',
                                    {
                                        name: item.gallery_category_name,
                                    },
                                )}{' '}
                                ({children.length})
                            </AppText>
                            <List withPadding>
                                {children.map((child) => (
                                    <List.Item key={child.id}>
                                        {child.title}
                                    </List.Item>
                                ))}
                            </List>
                        </div>
                    )}

                    <div>
                        <AppText fw={600} mb="xs">
                            {t(
                                'templeGalleryCategory.templeGalleryCategoryDeleteGalleries',
                                {
                                    name: item.gallery_category_name,
                                },
                            )}{' '}
                            ({galleries.length})
                        </AppText>
                        {galleries.length > 0 ? (
                            <List withPadding>
                                {galleries.map((gallery) => (
                                    <List.Item key={gallery.id}>
                                        {gallery.title}
                                    </List.Item>
                                ))}
                            </List>
                        ) : (
                            <AppText size="sm" c="dimmed">
                                {t(
                                    'templeGalleryCategory.templeGalleryCategoryDeleteEmpty',
                                    {
                                        name: item.gallery_category_name,
                                    },
                                )}
                            </AppText>
                        )}
                    </div>
                </Stack>
            }
            urls={{
                index: urls.index,
                delete: urls.delete,
            }}
        />
    );
}
