import type { ReactNode } from 'react';

import type {
    DropzoneProps as MantineDropzoneProps,
} from '@mantine/dropzone';

export type AppDropzoneAccept = MantineDropzoneProps['accept'];

export type AppDropzoneValidator = MantineDropzoneProps['validator'];

export type AppDropzoneFile = File;

export interface AppDropzoneProps {
    value: AppDropzoneFile[];

    onChange: (files: AppDropzoneFile[]) => void;

    accept?: AppDropzoneAccept;

    maxSize?: number;
    maxFiles?: number;
    maxTotalSize?: number;

    multiple?: boolean;
    disabled?: boolean;
    loading?: boolean;
    readOnly?: boolean;

    preventDuplicates?: boolean;

    label?: ReactNode;
    withAsterisk?: boolean;
    description?: ReactNode;
    placeholder?: ReactNode;

    error?: ReactNode;

    showFileList?: boolean;
    showFileSize?: boolean;

    validator?: AppDropzoneValidator;

    onReject?: MantineDropzoneProps['onReject'];

    onRemove?: (file: AppDropzoneFile) => void;

    className?: string;
}
