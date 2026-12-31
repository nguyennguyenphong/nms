import type {
    TempleGallery,
    TempleGalleryUrls,
} from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import { AdminResourceDeletePage, AppText } from '@/shared/ui';

export interface TempleGalleryDeleteProps {
    item: TempleGallery;
    itemsCount: number;
    urls: TempleGalleryUrls & { delete: string };
}

export default function TempleGalleryDeletePage({
    item,
    itemsCount,
    urls,
}: TempleGalleryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeGalleryDeleteTitle', {
                name: item.title,
            })}
            pageDescription={t('pageHeader.templeGalleryDeleteDescription', {
                name: item.title,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.templeGallery')}
            itemLabel={item.title}
            alertMessage={t('pageHeader.templeGalleryDeleteDescription', {
                name: item.title,
            })}
            details={
                itemsCount > 0 ? (
                    <AppText fw={600}>
                        {t('templeGallery.galleryItemsSummary', {
                            name: item.title,
                            count: itemsCount,
                        })}
                    </AppText>
                ) : (
                    <AppText size="sm" c="dimmed">
                        {t('templeGallery.galleryDeleteEmpty', {
                            name: item.title,
                        })}
                    </AppText>
                )
            }
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
