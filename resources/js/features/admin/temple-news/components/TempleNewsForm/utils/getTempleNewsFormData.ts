import type { TempleNewsFormData } from '@/features/admin/temple-news/components/TempleNewsForm/types';
import type { TempleNews } from '@/features/admin/temple-news/types';

export function getTempleNewsFormData(item?: TempleNews): TempleNewsFormData {
    const setting = item?.content_setting;
    const rawKeywords = setting?.meta_keywords ?? '';
    const parsedKeywords =
        typeof rawKeywords === 'string' && rawKeywords.trim() !== ''
            ? rawKeywords
                  .split(',')
                  .map((item) => item.trim())
                  .filter(Boolean)
            : [];

    return {
        category_id: item?.category_id ? String(item.category_id) : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        summary: item?.summary ?? '',
        content: item?.content ?? '',
        video_url: item?.video_url ?? '',
        priority_level: item ? String(item.priority_level) : '1',
        status: item?.status ?? 'published',
        published_at: item?.published_at_raw ?? '',
        sort_order: setting?.sort_order ? String(setting.sort_order) : '',
        is_public: setting?.is_public ?? true,
        is_featured: setting?.is_featured ?? false,
        is_breaking: setting?.is_breaking ?? false,
        is_repeated: setting?.is_repeated ?? false,
        allow_comment: setting?.allow_comment ?? true,
        allow_share: setting?.allow_share ?? true,
        allow_download: setting?.allow_download ?? false,
        allow_print: setting?.allow_print ?? false,
        thumbnail: item?.thumbnail ?? null,
        banner: item?.banner ?? null,
        remove_thumbnail: false,
        remove_banner: false,
        meta_title: setting?.meta_title ?? '',
        meta_slug: setting?.meta_slug ?? '',
        meta_description: setting?.meta_description ?? '',
        meta_keywords: parsedKeywords,
        canonical_url: setting?.canonical_url ?? '',
        version: item?.version,
    };
}

export function serializeTempleNewsFormData(
    data: TempleNewsFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    return {
        category_id: data.category_id ? Number(data.category_id) : null,
        title: data.title.trim(),
        slug: data.slug.trim() !== '' ? data.slug.trim() : null,
        summary: data.summary.trim(),
        content: data.content,
        video_url: data.video_url.trim() !== '' ? data.video_url.trim() : null,
        priority_level: Number(data.priority_level || '1'),
        status: data.status,
        published_at: data.published_at.trim() !== '' ? data.published_at.trim() : null,
        thumbnail: data.thumbnail,
        banner: data.banner,
        remove_thumbnail: data.remove_thumbnail,
        remove_banner: data.remove_banner,
        content_setting: {
            sort_order: data.sort_order.trim() !== '' ? Number(data.sort_order) : null,
            is_public: data.is_public,
            is_featured: data.is_featured,
            is_breaking: data.is_breaking,
            is_repeated: data.is_repeated,
            allow_comment: data.allow_comment,
            allow_share: data.allow_share,
            allow_download: data.allow_download,
            allow_print: data.allow_print,
            meta_title: data.meta_title.trim() !== '' ? data.meta_title.trim() : null,
            meta_slug: data.meta_slug.trim() !== '' ? data.meta_slug.trim() : null,
            meta_description: data.meta_description.trim() !== '' ? data.meta_description.trim() : null,
            meta_keywords: data.meta_keywords,
            canonical_url: data.canonical_url.trim() !== '' ? data.canonical_url.trim() : null,
        },
        ...(isUpdate && data.version !== undefined ? { version: data.version, _method: 'put' } : {}),
    };
}
