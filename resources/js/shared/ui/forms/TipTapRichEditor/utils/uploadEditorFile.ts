export type EditorUploadKind = 'image' | 'audio' | 'video' | 'attachment';

export interface EditorUploadResponse {
    url: string;
    path: string;
    name: string;
    size: number;
    mime_type: string;
    kind: EditorUploadKind;
}

const DEFAULT_UPLOAD_URL = '/admin/rich-editor/upload';
const MAX_IMAGE_BYTES = 5 * 1024 * 1024;
const MAX_MEDIA_BYTES = 10 * 1024 * 1024;
const MAX_VIDEO_BYTES = 50 * 1024 * 1024;

function resolveDefaultUploadUrl(): string {
    if (typeof window === 'undefined') {
        return DEFAULT_UPLOAD_URL;
    }

    const firstSegment = window.location.pathname.split('/').filter(Boolean)[0];
    return firstSegment ? `/${firstSegment}/rich-editor/upload` : DEFAULT_UPLOAD_URL;
}

function getCsrfToken(): string {
    if (typeof document === 'undefined') {
        return '';
    }

    const meta = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');
    return meta?.content ?? '';
}

function validateFileBeforeUpload(
    file: File,
    kind: EditorUploadKind,
    maxBytesOverride?: number,
): void {
    const defaultMaxBytes =
        kind === 'image'
            ? MAX_IMAGE_BYTES
            : kind === 'video'
              ? MAX_VIDEO_BYTES
              : MAX_MEDIA_BYTES;
    const maxBytes = maxBytesOverride ?? defaultMaxBytes;
    if (file.size > maxBytes) {
        const maxMb = Math.round(maxBytes / (1024 * 1024));
        throw new Error(`Dung lượng tệp vượt quá giới hạn ${maxMb}MB.`);
    }

    if (kind === 'image' && file.type === 'image/svg+xml') {
        throw new Error('Không hỗ trợ tải lên tệp SVG vì lý do bảo mật.');
    }
}

export async function uploadEditorFile(
    file: File,
    kind: EditorUploadKind,
    uploadUrl: string = resolveDefaultUploadUrl(),
    context?: string,
    maxBytesOverride?: number,
): Promise<string> {
    validateFileBeforeUpload(file, kind, maxBytesOverride);

    const formData = new FormData();
    formData.append('file', file);
    formData.append('kind', kind);
    if (context && context.trim() !== '') {
        formData.append('context', context.trim());
    }

    const csrfToken = getCsrfToken();
    const response = await fetch(uploadUrl, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
        },
        body: formData,
        credentials: 'same-origin',
    });

    const payload = await response.json().catch(() => null);

    if (!response.ok) {
        const firstValidationError =
            payload?.errors && typeof payload.errors === 'object'
                ? Object.values(payload.errors).flat()[0]
                : null;
        const message =
            (typeof firstValidationError === 'string' && firstValidationError) ||
            payload?.message ||
            'Tải tệp lên thất bại. Vui lòng thử lại.';
        throw new Error(message);
    }

    const url = payload?.data?.url;
    if (typeof url !== 'string' || url.trim() === '') {
        throw new Error('Máy chủ không trả về URL tệp hợp lệ.');
    }

    return url;
}
