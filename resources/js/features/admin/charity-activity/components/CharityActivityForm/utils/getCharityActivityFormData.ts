import type { CharityActivityFormData } from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import type { CharityActivity } from '@/features/admin/charity-activity/types';

export function getCharityActivityFormData(
    item?: CharityActivity,
): CharityActivityFormData {
    const rawKeywords = item?.meta_keywords;
    const metaKeywords = Array.isArray(rawKeywords)
        ? rawKeywords
        : typeof rawKeywords === 'string' && rawKeywords.trim() !== ''
          ? rawKeywords
                .split(',')
                .map((k) => k.trim())
                .filter(Boolean)
          : [];

    return {
        fund_id: item?.fund_id ? String(item.fund_id) : '',
        type: item?.type ?? '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        content: item?.content ?? '',
        address: item?.address ?? '',
        start_date: item?.start_date ?? '',
        end_date: item?.end_date ?? '',
        target_amount: item?.target_amount ?? '',
        status: item?.status ?? 'planned',
        is_public: item?.is_public ?? true,
        is_featured: item?.is_featured ?? false,
        is_breaking: item?.is_breaking ?? false,
        is_repeated: item?.is_repeated ?? false,
        allow_comment: item?.allow_comment ?? true,
        allow_share: item?.allow_share ?? true,
        allow_download: item?.allow_download ?? false,
        allow_print: item?.allow_print ?? false,
        thumbnail: item?.thumbnail ?? null,
        banner: item?.banner ?? null,
        remove_thumbnail: false,
        remove_banner: false,
        meta_title: item?.meta_title ?? '',
        meta_slug: item?.meta_slug ?? '',
        meta_description: item?.meta_description ?? '',
        meta_keywords: metaKeywords,
        canonical_url: item?.canonical_url ?? '',
        tags: item?.tag_names ?? item?.tags?.map((tag) => tag.name) ?? [],
        version: item?.version,
    };
}
