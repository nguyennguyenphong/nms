import type { SyntheticEvent } from 'react';
import { useEffect } from 'react';

import { templeGallerySchema } from '@/features/admin/temple-gallery/schemas/templeGallerySchema';
import type {
    TempleGallery,
    TempleGalleryFormData,
} from '@/features/admin/temple-gallery/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

function getInitialValues(item?: TempleGallery): TempleGalleryFormData {
    return {
        gallery_category_id: item?.gallery_category_id
            ? String(item.gallery_category_id)
            : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        content: item?.content ?? '',
        event_date: item?.event_date ?? '',
        location: item?.location ?? '',
        photographer: item?.photographer ?? '',
        status: item?.status ?? 'published',
        is_featured: item?.is_featured ?? false,
        display_order: item ? String(item.display_order) : '',
        thumbnail: item?.thumbnail ?? null,
        banner: item?.banner ?? null,
        remove_thumbnail: false,
        remove_banner: false,
        photos: [],
        videos: [],
        removed_item_ids: [],
        version: item?.version,
    };
}

export default function useTempleGalleryForm({
    item,
    actionUrl,
}: {
    item?: TempleGallery;
    actionUrl: string;
}) {
    const form = useValidatedInertiaForm<TempleGalleryFormData>({
        initialValues: getInitialValues(item),
        schema: templeGallerySchema,
    });
    const { transform } = form;

    useEffect(() => {
        transform((data) => {
            const trimmedTitle = data.title.trim();
            const trimmedSlug = data.slug.trim();
            const trimmedDescription = data.description.trim();
            const trimmedLocation = data.location.trim();
            const trimmedPhotographer = data.photographer.trim();
            const parsedOrder =
                data.display_order.trim() !== ''
                    ? Number(data.display_order)
                    : null;

            return {
                ...(item
                    ? { _method: 'put', version: data.version ?? item.version }
                    : {}),
                gallery_category_id: data.gallery_category_id
                    ? Number(data.gallery_category_id)
                    : '',
                title: trimmedTitle,
                slug: trimmedSlug !== '' ? trimmedSlug : null,
                description:
                    trimmedDescription !== '' ? trimmedDescription : null,
                content: data.content || null,
                event_date: data.event_date || null,
                location: trimmedLocation !== '' ? trimmedLocation : null,
                photographer:
                    trimmedPhotographer !== '' ? trimmedPhotographer : null,
                status: data.status,
                is_featured: data.is_featured,
                display_order: parsedOrder,
                thumbnail:
                    data.thumbnail instanceof File ? data.thumbnail : null,
                banner: data.banner instanceof File ? data.banner : null,
                remove_thumbnail: data.remove_thumbnail,
                remove_banner: data.remove_banner,
                photos: data.photos,
                videos: data.videos,
                removed_item_ids: data.removed_item_ids,
            } as unknown as TempleGalleryFormData;
        });
    }, [item, transform]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        if (form.processing || !form.validate()) {
            return;
        }
        form.post(actionUrl, {
            preserveScroll: true,
            forceFormData: true,
        });
    }

    return { form, submit };
}
