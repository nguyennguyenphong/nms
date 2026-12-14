import type {
    ScriptureFormData,
    TempleScripture,
} from '@/features/admin/temple-scripture/types';

export function getScriptureFormData(item?: TempleScripture): ScriptureFormData {
    return {
        category_id: item?.category_id ? String(item.category_id) : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        author: item?.author ?? '',
        translator: item?.translator ?? '',
        summary: item?.summary ?? '',
        content: item?.content ?? '',
        cover_image: item?.cover_image ?? null,
        pdf_url: item?.pdf_url ?? null,
        epub_url: item?.epub_url ?? null,
        is_featured: item?.is_featured ?? false,
        is_public: item?.is_public ?? true,
        is_downloaded: item?.is_downloaded ?? true,
        remove_cover_image: false,
        remove_pdf_url: false,
        remove_epub_url: false,
        version: item?.version,
    };
}

export function serializeScriptureFormData(
    data: ScriptureFormData,
    isUpdate: boolean,
): Record<string, unknown> {
    const trimmedSlug = data.slug.trim();
    const trimmedAuthor = data.author.trim();
    const trimmedTranslator = data.translator.trim();
    const trimmedContent = data.content.trim();

    const payload: Record<string, unknown> = {
        category_id: data.category_id ? Number(data.category_id) : '',
        title: data.title.trim(),
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        author: trimmedAuthor !== '' ? trimmedAuthor : null,
        translator: trimmedTranslator !== '' ? trimmedTranslator : null,
        summary: data.summary.trim(),
        content: trimmedContent !== '' ? trimmedContent : null,
        is_featured: data.is_featured,
        is_public: data.is_public,
        is_downloaded: data.is_downloaded,
        remove_cover_image: data.remove_cover_image,
        remove_pdf_url: data.remove_pdf_url,
        remove_epub_url: data.remove_epub_url,
    };

    if (data.cover_image instanceof File) {
        payload.cover_image = data.cover_image;
    }

    if (data.pdf_url instanceof File) {
        payload.pdf_url = data.pdf_url;
    }

    if (data.epub_url instanceof File) {
        payload.epub_url = data.epub_url;
    }

    if (isUpdate) {
        payload._method = 'PUT';
        if (data.version !== undefined) {
            payload.version = data.version;
        }
    }

    return payload;
}
