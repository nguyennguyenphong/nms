import { usePage } from '@inertiajs/react';
import {
    Box,
    Input,
    Skeleton,
    Stack,
    Text,
    useMantineColorScheme,
} from '@mantine/core';
import { useEffect, useId, useRef, useState } from 'react';

import { useTranslation } from '@/shared/i18n';
import { getTinyMceInitConfig } from '@/shared/ui/forms/TinyMCEEditor/config/tinymceConfig';
import { useTinyMceScript } from '@/shared/ui/forms/TinyMCEEditor/hooks/useTinyMceScript';
import type { TinyMCEEditorProps } from '@/shared/ui/forms/TinyMCEEditor/types';
import {
    DEFAULT_MEDIA_CONFIG,
    openTinyMceFilePicker,
    type TinyMCEFilePickerCallback,
    type TinyMCEFilePickerMeta,
    type TinyMCEUploadValidationContext,
    uploadTinyMceImage,
} from '@/shared/ui/forms/TinyMCEEditor/utils/uploadTinyMceFile';

interface TinyMCEInstance {
    id: string;
    getContent: () => string;
    setContent: (html: string) => void;
    insertContent: (html: string) => void;
    on: (event: string, callback: () => void) => void;
    remove: () => void;
    mode?: { set: (mode: 'design' | 'readonly') => void };
    ui?: {
        registry: {
            addButton: (
                name: string,
                spec: {
                    text?: string;
                    icon?: string;
                    tooltip?: string;
                    onAction: () => void;
                },
            ) => void;
        };
    };
}

interface TinyMCEGlobal {
    init: (config: Record<string, unknown>) => Promise<TinyMCEInstance[]>;
    get?: (id: string) => TinyMCEInstance | null;
}

export default function TinyMCEEditor({
    label,
    description,
    placeholder,
    value,
    defaultValue = '',
    onChange,
    error,
    required = false,
    disabled = false,
    readOnly = false,
    toolbar = 'full',
    minHeight = 420,
    maxHeight,
    menubar = true,
    apiKey,
    uploadUrl,
    uploadContext,
    onImageUpload,
    onUploadError,
    numberImage,
    maxMediaFiles = 3,
    className,
}: TinyMCEEditorProps) {
    const { t } = useTranslation();
    const { mediaConfig: sharedMediaConfig } = usePage().props;
    const { colorScheme } = useMantineColorScheme();
    const isDark = colorScheme === 'dark';
    const textareaId = useId();

    const hostRef = useRef<HTMLTextAreaElement | null>(null);
    const editorRef = useRef<TinyMCEInstance | null>(null);
    const latestValueRef = useRef(value ?? defaultValue ?? '');
    const uploadedImageBytesRef = useRef(0);
    const isReadOnlyMode = disabled || readOnly;
    const readOnlyRef = useRef(isReadOnlyMode);

    const mediaConfig = sharedMediaConfig ?? DEFAULT_MEDIA_CONFIG;

    const callbacksRef = useRef({
        onChange,
        onImageUpload,
        onUploadError,
        errorTitle: t('notifications.error'),
        numberImage,
        maxMediaFiles,
        mediaConfig,
    });

    const [mounted, setMounted] = useState(false);

    useEffect(() => {
        latestValueRef.current = value ?? defaultValue ?? '';
    }, [value, defaultValue]);

    useEffect(() => {
        readOnlyRef.current = isReadOnlyMode;
    }, [isReadOnlyMode]);

    useEffect(() => {
        callbacksRef.current = {
            onChange,
            onImageUpload,
            onUploadError,
            errorTitle: t('notifications.error'),
            numberImage,
            maxMediaFiles,
            mediaConfig,
        };
    }, [
        onChange,
        onImageUpload,
        onUploadError,
        t,
        numberImage,
        maxMediaFiles,
        mediaConfig,
    ]);

    const { ready, loadError, isGplSource } = useTinyMceScript(apiKey);

    useEffect(() => {
        if (!ready || !hostRef.current) {
            return;
        }

        const tinymce = (window as unknown as { tinymce?: TinyMCEGlobal }).tinymce;
        if (!tinymce) {
            return;
        }

        let disposed = false;
        const targetEl = hostRef.current;

        const existingInstance = tinymce.get?.(targetEl.id);
        if (existingInstance) {
            existingInstance.remove();
        }

        const buildValidationContext = (): TinyMCEUploadValidationContext => ({
            getEditorHtml: () => editorRef.current?.getContent() ?? '',
            numberImage: callbacksRef.current.numberImage,
            maxMediaFiles: callbacksRef.current.maxMediaFiles,
            mediaConfig: callbacksRef.current.mediaConfig,
            getUploadedImageBytes: () => uploadedImageBytesRef.current,
            addUploadedImageBytes: (bytes: number) => {
                uploadedImageBytesRef.current += bytes;
            },
        });

        const config = {
            ...getTinyMceInitConfig({
                target: targetEl,
                placeholder,
                toolbar,
                minHeight,
                maxHeight,
                menubar,
                readOnly: readOnlyRef.current,
                isDark,
                useGplLicense: isGplSource,
            }),
            images_upload_handler: (blobInfo: {
                blob: () => Blob;
                filename: () => string;
            }) =>
                uploadTinyMceImage({
                    blob: blobInfo.blob(),
                    filename: blobInfo.filename(),
                    uploadUrl,
                    uploadContext,
                    onImageUpload: callbacksRef.current.onImageUpload,
                    onUploadError: callbacksRef.current.onUploadError,
                    errorTitle: callbacksRef.current.errorTitle,
                    validation: buildValidationContext(),
                }),
            file_picker_callback: (
                callback: TinyMCEFilePickerCallback,
                _value: string,
                meta: TinyMCEFilePickerMeta,
            ) => {
                openTinyMceFilePicker({
                    callback,
                    meta,
                    uploadUrl,
                    uploadContext,
                    onImageUpload: callbacksRef.current.onImageUpload,
                    onUploadError: callbacksRef.current.onUploadError,
                    errorTitle: callbacksRef.current.errorTitle,
                    validation: buildValidationContext(),
                });
            },
            setup: (editor: TinyMCEInstance) => {
                editor.ui?.registry.addButton('uploadpdf', {
                    icon: 'new-document',
                    text: 'PDF',
                    tooltip: 'Tải lên tệp PDF',
                    onAction: () => {
                        openTinyMceFilePicker({
                            meta: { filetype: 'file' },
                            uploadUrl,
                            uploadContext,
                            onUploadError: callbacksRef.current.onUploadError,
                            errorTitle: callbacksRef.current.errorTitle,
                            validation: buildValidationContext(),
                            callback: (url, meta) => {
                                const label = meta?.text || 'Tải xuống PDF';
                                const safeHref = url.replace(/"/g, '&quot;');
                                const safeText = label
                                    .replace(/&/g, '&amp;')
                                    .replace(/</g, '&lt;')
                                    .replace(/>/g, '&gt;');
                                editor.insertContent(
                                    `<a href="${safeHref}" target="_blank" rel="noopener noreferrer">${safeText}</a>`,
                                );
                            },
                        });
                    },
                });

                editor.on('init', () => {
                    if (disposed) {
                        return;
                    }
                    if (latestValueRef.current) {
                        editor.setContent(latestValueRef.current);
                    }
                    setMounted(true);
                });

                editor.on('change input undo redo blur', () => {
                    if (!disposed) {
                        callbacksRef.current.onChange?.(editor.getContent());
                    }
                });
            },
        };

        void tinymce.init(config).then((editors) => {
            const initializedEditor = editors[0] ?? null;
            if (disposed) {
                initializedEditor?.remove();
                return;
            }
            editorRef.current = initializedEditor;
        });

        return () => {
            disposed = true;
            setMounted(false);
            if (editorRef.current) {
                editorRef.current.remove();
                editorRef.current = null;
            } else if (targetEl.id) {
                tinymce.get?.(targetEl.id)?.remove();
            }
        };
    }, [
        ready,
        isDark,
        isGplSource,
        toolbar,
        minHeight,
        maxHeight,
        menubar,
        placeholder,
        uploadUrl,
        uploadContext,
    ]);

    useEffect(() => {
        const editor = editorRef.current;
        if (!editor || !mounted) {
            return;
        }

        editor.mode?.set(isReadOnlyMode ? 'readonly' : 'design');
    }, [isReadOnlyMode, mounted]);

    useEffect(() => {
        const editor = editorRef.current;
        if (!editor || !mounted || value === undefined) {
            return;
        }

        if (value !== editor.getContent()) {
            editor.setContent(value);
        }
    }, [value, mounted]);

    return (
        <Input.Wrapper
            label={label}
            description={description}
            error={error}
            required={required}
            className={className}
        >
            <Stack gap={6} mt={4}>
                {!mounted && !loadError && (
                    <Skeleton height={minHeight} radius="md" />
                )}

                {loadError && (
                    <Text c="red" size="sm" style={{ marginTop: 5 }}>
                        {loadError}
                    </Text>
                )}

                <Box
                    style={{
                        display: loadError ? 'none' : 'block',
                        visibility: mounted ? 'visible' : 'hidden',
                        height: mounted ? 'auto' : 0,
                        overflow: mounted ? 'visible' : 'hidden',
                    }}
                >
                    <textarea
                        id={textareaId}
                        ref={hostRef}
                        defaultValue={value ?? defaultValue}
                        style={{ width: '100%', minHeight }}
                    />
                </Box>
            </Stack>
        </Input.Wrapper>
    );
}
