import { notifications } from '@mantine/notifications';

import type { AdminMediaConfig } from '@/shared/types/admin';
import {
    type EditorUploadKind,
    uploadEditorFile,
} from '@/shared/ui/forms/TipTapRichEditor/utils/uploadEditorFile';

export type TinyMCEFilePickerType = 'file' | 'image' | 'media';

export interface TinyMCEFilePickerMeta {
    filetype: TinyMCEFilePickerType;
}

export type TinyMCEFilePickerCallback = (
    url: string,
    meta?: Record<string, string>,
) => void;

export const DEFAULT_MEDIA_CONFIG: AdminMediaConfig = {
    imageMaxFiles: 15,
    imageMaxSizeKb: 10240,
    documentMaxFiles: 3,
    documentMaxSizeKb: 20480,
    videoMaxFiles: 1,
    videoMaxSizeKb: 102400,
    audioMaxFiles: 2,
    audioMaxSizeKb: 30720,
};

export interface TinyMCEUploadValidationContext {
    getEditorHtml: () => string;
    numberImage?: number;
    maxMediaFiles: number;
    mediaConfig: AdminMediaConfig;
    getUploadedImageBytes: () => number;
    addUploadedImageBytes: (bytes: number) => void;
}

function resolveAcceptAttribute(filetype: TinyMCEFilePickerType): string {
    if (filetype === 'image') {
        return 'image/*';
    }

    if (filetype === 'media') {
        return 'video/mp4,video/webm,video/ogg,video/quicktime,audio/mpeg,audio/mp3,audio/wav,.mp4,.webm,.ogg,.mov,.mp3,.wav';
    }

    return 'application/pdf,.pdf';
}

function resolveUploadKind(
    filetype: TinyMCEFilePickerType,
    file: File,
): EditorUploadKind {
    if (filetype === 'image') {
        return 'image';
    }

    if (filetype === 'media') {
        return file.type.startsWith('audio/') ? 'audio' : 'video';
    }

    return 'attachment';
}

export function countEditorMediaAndImages(html: string): {
    imageCount: number;
    mediaCount: number;
} {
    if (typeof DOMParser === 'undefined' || !html) {
        return { imageCount: 0, mediaCount: 0 };
    }

    const doc = new DOMParser().parseFromString(html, 'text/html');
    const imageCount = doc.querySelectorAll('img').length;
    const videoAudioCount = doc.querySelectorAll('video, audio').length;
    const pdfLinkCount = Array.from(doc.querySelectorAll('a[href]')).filter(
        (anchor) => {
            const href = (anchor.getAttribute('href') ?? '').toLowerCase();
            return /\.pdf(\?|$|#)/.test(href);
        },
    ).length;

    return {
        imageCount,
        mediaCount: videoAudioCount + pdfLinkCount,
    };
}

function resolveMaxBytesForKind(
    kind: EditorUploadKind,
    mediaConfig: AdminMediaConfig,
): number {
    if (kind === 'image') {
        return mediaConfig.imageMaxSizeKb * 1024;
    }

    if (kind === 'video') {
        return mediaConfig.videoMaxSizeKb * 1024;
    }

    if (kind === 'audio') {
        return mediaConfig.audioMaxSizeKb * 1024;
    }

    return mediaConfig.documentMaxSizeKb * 1024;
}

function formatSizeMb(bytes: number): string {
    return `${Math.round((bytes / (1024 * 1024)) * 10) / 10}MB`;
}

function validateBeforeTinyMceUpload(
    file: File,
    kind: EditorUploadKind,
    validation: TinyMCEUploadValidationContext,
): number {
    const { imageCount, mediaCount } = countEditorMediaAndImages(
        validation.getEditorHtml(),
    );
    const singleFileMaxBytes = resolveMaxBytesForKind(
        kind,
        validation.mediaConfig,
    );

    if (kind === 'image') {
        const effectiveMaxImages =
            validation.numberImage ?? validation.mediaConfig.imageMaxFiles;

        if (effectiveMaxImages <= 0 || imageCount + 1 > effectiveMaxImages) {
            throw new Error(
                `Chỉ được phép chọn tối đa ${effectiveMaxImages} hình ảnh.`,
            );
        }

        if (file.size > singleFileMaxBytes) {
            throw new Error(
                `Dung lượng mỗi hình ảnh không được vượt quá ${formatSizeMb(singleFileMaxBytes)}.`,
            );
        }

        const totalImageBudgetBytes = effectiveMaxImages * singleFileMaxBytes;
        const nextTotalBytes = validation.getUploadedImageBytes() + file.size;

        if (nextTotalBytes > totalImageBudgetBytes) {
            throw new Error(
                `Tổng dung lượng hình ảnh vượt quá giới hạn ${formatSizeMb(totalImageBudgetBytes)} (${effectiveMaxImages} ảnh × ${formatSizeMb(singleFileMaxBytes)}).`,
            );
        }

        return singleFileMaxBytes;
    }

    if (mediaCount + 1 > validation.maxMediaFiles) {
        throw new Error(
            `Chỉ được phép tải lên tối đa ${validation.maxMediaFiles} tệp PDF, video hoặc âm thanh.`,
        );
    }

    if (file.size > singleFileMaxBytes) {
        throw new Error(
            `Dung lượng tệp vượt quá giới hạn ${formatSizeMb(singleFileMaxBytes)}.`,
        );
    }

    return singleFileMaxBytes;
}

function showUploadErrorNotification(
    errorTitle: string,
    error: unknown,
    fallbackMessage: string,
    onUploadError?: (error: unknown) => void,
): void {
    const message = error instanceof Error ? error.message : fallbackMessage;

    notifications.show({
        title: errorTitle,
        message,
        color: 'red',
    });

    onUploadError?.(error);
}

export async function uploadTinyMceImage(options: {
    blob: Blob;
    filename: string;
    uploadUrl?: string;
    uploadContext?: string;
    onImageUpload?: (file: File) => Promise<string>;
    onUploadError?: (error: unknown) => void;
    errorTitle: string;
    validation: TinyMCEUploadValidationContext;
}): Promise<string> {
    const file = new File([options.blob], options.filename || 'image.png', {
        type: options.blob.type || 'image/png',
    });

    try {
        const maxBytes = validateBeforeTinyMceUpload(
            file,
            'image',
            options.validation,
        );

        const url = options.onImageUpload
            ? await options.onImageUpload(file)
            : await uploadEditorFile(
                  file,
                  'image',
                  options.uploadUrl,
                  options.uploadContext,
                  maxBytes,
              );

        options.validation.addUploadedImageBytes(file.size);

        return url;
    } catch (error) {
        showUploadErrorNotification(
            options.errorTitle,
            error,
            'Tải ảnh lên thất bại. Vui lòng thử lại.',
            options.onUploadError,
        );
        throw error;
    }
}

export function openTinyMceFilePicker(options: {
    callback: TinyMCEFilePickerCallback;
    meta: TinyMCEFilePickerMeta;
    uploadUrl?: string;
    uploadContext?: string;
    onImageUpload?: (file: File) => Promise<string>;
    onUploadError?: (error: unknown) => void;
    errorTitle: string;
    validation: TinyMCEUploadValidationContext;
}): void {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = resolveAcceptAttribute(options.meta.filetype);

    input.onchange = async () => {
        const file = input.files?.[0];
        if (!file) {
            return;
        }

        const kind = resolveUploadKind(options.meta.filetype, file);

        try {
            const maxBytes = validateBeforeTinyMceUpload(
                file,
                kind,
                options.validation,
            );

            const url =
                kind === 'image' && options.onImageUpload
                    ? await options.onImageUpload(file)
                    : await uploadEditorFile(
                          file,
                          kind,
                          options.uploadUrl,
                          options.uploadContext,
                          maxBytes,
                      );

            if (kind === 'image') {
                options.validation.addUploadedImageBytes(file.size);
            }

            if (options.meta.filetype === 'image') {
                options.callback(url, { alt: file.name });
                return;
            }

            if (options.meta.filetype === 'media') {
                options.callback(url, { title: file.name });
                return;
            }

            options.callback(url, { text: file.name, title: file.name });
        } catch (error) {
            showUploadErrorNotification(
                options.errorTitle,
                error,
                'Tải tệp lên thất bại. Vui lòng thử lại.',
                options.onUploadError,
            );
        }
    };

    input.click();
}
