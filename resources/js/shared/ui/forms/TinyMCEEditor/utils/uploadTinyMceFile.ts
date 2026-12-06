import { uploadEditorFile } from '@/shared/ui/forms/TipTapRichEditor/utils/uploadEditorFile';
import { notifications } from '@mantine/notifications';

export async function uploadTinyMceImage(options: {
    blob: Blob;
    filename: string;
    uploadUrl?: string;
    uploadContext?: string;
    onImageUpload?: (file: File) => Promise<string>;
    onUploadError?: (error: unknown) => void;
    errorTitle: string;
}): Promise<string> {
    const file = new File([options.blob], options.filename || 'image.png', {
        type: options.blob.type || 'image/png',
    });

    try {
        if (options.onImageUpload) {
            return await options.onImageUpload(file);
        }

        return await uploadEditorFile(
            file,
            'image',
            options.uploadUrl,
            options.uploadContext,
        );
    } catch (error) {
        const message =
            error instanceof Error
                ? error.message
                : 'Tải ảnh lên thất bại. Vui lòng thử lại.';

        notifications.show({
            title: options.errorTitle,
            message,
            color: 'red',
        });

        options.onUploadError?.(error);
        throw error;
    }
}
