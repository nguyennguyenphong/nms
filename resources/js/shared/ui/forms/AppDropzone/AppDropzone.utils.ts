import type { AppDropzoneFile } from '@/shared/ui/forms/AppDropzone/AppDropzone.types';

export function formatFileSize(bytes: number): string {
    if (bytes === 0) {
        return '0 Bytes';
    }

    const units = ['Bytes', 'KB', 'MB', 'GB'];

    const index = Math.min(
        Math.floor(Math.log(bytes) / Math.log(1024)),
        units.length - 1,
    );

    const size = bytes / Math.pow(1024, index);

    return `${Number(size.toFixed(2))} ${units[index]}`;
}

export function getFileKey(file: AppDropzoneFile): string {
    return [
        file.name,
        file.size,
        file.lastModified,
    ].join('-');
}

export function isDuplicateFile(
    file: AppDropzoneFile,
    files: AppDropzoneFile[],
): boolean {
    const fileKey = getFileKey(file);

    return files.some(
        (existingFile) => getFileKey(existingFile) === fileKey,
    );
}
