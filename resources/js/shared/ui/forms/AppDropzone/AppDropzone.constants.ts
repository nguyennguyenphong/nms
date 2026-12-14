import {
    IMAGE_MIME_TYPE,
    PDF_MIME_TYPE,
    MS_WORD_MIME_TYPE,
    MS_EXCEL_MIME_TYPE,
    MS_POWERPOINT_MIME_TYPE,
} from '@mantine/dropzone';

export const APP_DROPZONE_PRESETS = {
    image: {
        accept: IMAGE_MIME_TYPE,
        maxSize: 10 * 1024 * 1024,
    },

    document: {
        accept: [
            ...MS_WORD_MIME_TYPE,
            ...MS_EXCEL_MIME_TYPE,
            ...MS_POWERPOINT_MIME_TYPE,
            ...PDF_MIME_TYPE,
        ],
        maxSize: 10 * 1024 * 1024,
    },

    pdf: {
        accept: PDF_MIME_TYPE,
        maxSize: 20 * 1024 * 1024,
    },

    video: {
        accept: {
            'video/mp4': ['.mp4'],
            'video/quicktime': ['.mov'],
            'video/webm': ['.webm'],
            'video/x-m4v': ['.m4v'],
            'video/x-msvideo': ['.avi'],
        },
        maxSize: 100 * 1024 * 1024,
    },
} as const;

export const APP_DROPZONE_DEFAULTS = {
    maxSize: 5 * 1024 * 1024,
    maxFiles: 10,
    maxTotalSize: 50 * 1024 * 1024,
    multiple: true,
    preventDuplicates: true,
} as const;
