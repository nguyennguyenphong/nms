export type EditorUploadKind =
    | 'image'
    | 'document'
    | 'video'
    | 'audio'
    | 'attachment';

function getCookieValue(name: string): string | null {
    if (typeof document === 'undefined') {
        return null;
    }

    const prefix = `${name}=`;
    const match = document.cookie
        .split(';')
        .map((part) => part.trim())
        .find((part) => part.startsWith(prefix));

    return match ? decodeURIComponent(match.slice(prefix.length)) : null;
}

function resolveDefaultUploadUrl(): string {
    if (typeof document !== 'undefined') {
        const metaUrl = document
            .querySelector('meta[name="rich-editor-upload-url"]')
            ?.getAttribute('content');
        if (metaUrl) {
            return metaUrl;
        }
    }

    if (typeof window !== 'undefined') {
        const firstSegment = window.location.pathname.split('/').filter(Boolean)[0];
        if (firstSegment) {
            return `/${firstSegment}/rich-editor/upload`;
        }
    }

    return '/rich-editor/upload';
}

export async function uploadEditorFile(
    file: File,
    kind: EditorUploadKind = 'image',
    uploadUrl?: string,
    uploadContext?: string,
    maxBytes?: number,
): Promise<string> {
    if (typeof maxBytes === 'number' && maxBytes > 0 && file.size > maxBytes) {
        const maxMb = (maxBytes / (1024 * 1024)).toFixed(1).replace(/\.0$/, '');
        throw new Error(`Tệp vượt quá giới hạn ${maxMb} MB.`);
    }

    const formData = new FormData();
    formData.append('file', file);
    formData.append('kind', kind);
    if (uploadContext) {
        formData.append('context', uploadContext);
    }

    const headers: Record<string, string> = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };

    const csrfMeta =
        typeof document !== 'undefined'
            ? document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            : null;
    if (csrfMeta) {
        headers['X-CSRF-TOKEN'] = csrfMeta;
    } else {
        const xsrfToken = getCookieValue('XSRF-TOKEN');
        if (xsrfToken) {
            headers['X-XSRF-TOKEN'] = xsrfToken;
        }
    }

    const response = await fetch(uploadUrl || resolveDefaultUploadUrl(), {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers,
    });

    const payload = (await response.json().catch(() => null)) as {
        success?: boolean;
        message?: string;
        data?: { url?: string };
        errors?: Record<string, string[]>;
    } | null;

    if (!response.ok || !payload?.data?.url) {
        const firstValidationError = payload?.errors
            ? Object.values(payload.errors).flat()[0]
            : undefined;
        throw new Error(
            firstValidationError ||
                payload?.message ||
                'Tải tệp lên thất bại. Vui lòng thử lại.',
        );
    }

    return payload.data.url;
}
