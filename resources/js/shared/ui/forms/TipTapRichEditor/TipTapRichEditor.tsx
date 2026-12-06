import { uploadEditorFile } from '@/shared/ui/forms/TipTapRichEditor/utils/uploadEditorFile';
import { notifications } from '@mantine/notifications';
import { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
    Box,
    Group,
    Stack,
} from '@mantine/core';
import { RichTextEditor } from '@mantine/tiptap';
import { useEditor } from '@tiptap/react';

import {
    createTipTapExtensions,
    type TocAnchor,
} from '@/shared/ui/extentions/tiptap';

import EditorToolbar from '@/shared/ui/forms/TipTapRichEditor/components/EditorToolbar';
import SpecialCharacterDialog from '@/shared/ui/forms/TipTapRichEditor/components/SpecialCharacterDialog';
import EmojiPickerDialog from '@/shared/ui/forms/TipTapRichEditor/components/EmojiPickerDialog';
import EditorTableOfContents from '@/shared/ui/forms/TipTapRichEditor/components/EditorTableOfContents';

import type { TipTapRichEditorProps } from '@/shared/ui/forms/TipTapRichEditor/types';

import '@mantine/tiptap/styles.css';
import '@/shared/ui/forms/TipTapRichEditor/styles/editor.css';
import { AppText } from '@/shared/ui/typography/AppText';
import SectionCard from '@/shared/ui/layout/SectionCard';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import { useTranslation } from "@/shared/i18n";

export default function TipTapRichEditor({
    value,
    defaultValue,
    onChange,
    onJsonChange,
    label,
    description,
    placeholder = 'Nhập nội dung bài viết',
    error,
    required = false,
    disabled = false,
    readOnly = false,
    minHeight = 360,
    maxHeight,
    toolbar = 'full',
    showFooter = true,
    showWordCount = true,
    showCharacterCount = true,
    showTableOfContents = false,
    maxLength,
    extensions: customExtensions,
    onImageUpload,
    onFileUpload,
    onUploadFile,
    uploadUrl,
    uploadContext,
    onUploadError,
    onReady,
    className,
}: TipTapRichEditorProps) {
    const { t } = useTranslation();
    const imageInputRef = useRef<HTMLInputElement>(null);
    const pdfInputRef = useRef<HTMLInputElement>(null);
    const audioInputRef = useRef<HTMLInputElement>(null);
    const [specialCharacterOpened, setSpecialCharacterOpened] = useState(false);
    const [emojiOpened, setEmojiOpened] = useState(false);
    const [tocAnchors, setTocAnchors] = useState<TocAnchor[]>([]);

    const extensions = useMemo(() => {
        const base = createTipTapExtensions({
            placeholder,
            maxLength,
            onTocUpdate: setTocAnchors,
        });

        return customExtensions?.length
            ? [...base, ...customExtensions]
            : base;
    }, [placeholder, maxLength, customExtensions]);

    const editor = useEditor({
        extensions,
        content: value ?? defaultValue ?? '',
        immediatelyRender: false,
        shouldRerenderOnTransaction: true,
        editable: !disabled && !readOnly,
        onUpdate: ({ editor: currentEditor }) => {
            onChange?.(currentEditor.getHTML());
            onJsonChange?.(currentEditor.getJSON() as Record<string, unknown>);
        },
    });

    useEffect(() => {
        if (!editor) return;

        const incoming = value ?? '';
        if (incoming !== editor.getHTML()) {
            editor.commands.setContent(incoming, { emitUpdate: false });
        }
    }, [editor, value]);

    useEffect(() => {
        editor?.setEditable(!disabled && !readOnly);
    }, [editor, disabled, readOnly]);

    useEffect(() => {
        if (editor) onReady?.(editor);
    }, [editor, onReady]);

    const resolveUploadedUrl = useCallback(
        async (
            file: File,
            kind: 'image' | 'audio' | 'video' | 'attachment',
        ): Promise<string> => {
            if (kind === 'image' && onImageUpload) {
                return await onImageUpload(file);
            }

            if (onFileUpload) {
                const media = await onFileUpload(file);
                return media.url;
            }

            if (onUploadFile) {
                return await onUploadFile(file, kind);
            }

            return await uploadEditorFile(file, kind, uploadUrl, uploadContext);
        },
        [onImageUpload, onFileUpload, onUploadFile, uploadUrl, uploadContext],
    );

    const insertImage = useCallback(async (file: File) => {
    if (!editor) return;

    if (!file.type.startsWith('image/')) {
        throw new Error('Tệp được chọn không phải hình ảnh.');
    }

    const url = await resolveUploadedUrl(file, 'image');
    if (!url) throw new Error('Máy chủ không trả về URL hình ảnh.');

    editor.chain().focus().setImage({
        src: url,
        alt: file.name,
        title: file.name,
    }).run();
}, [editor, resolveUploadedUrl]);

const insertPdf = useCallback(async (file: File) => {
    if (!editor) return;

    if (file.type !== 'application/pdf') {
        throw new Error('Vui lòng chọn tệp PDF.');
    }

    const url = await resolveUploadedUrl(file, 'attachment');
    if (!url) throw new Error('Máy chủ không trả về URL tài liệu.');

    editor.chain().focus().insertContent({
        type: 'pdfEmbed',
        attrs: {
            src: url,
            title: file.name,
            width: '100%',
            height: '640px',
        },
    }).run();
}, [editor, resolveUploadedUrl]);

const insertAudio = useCallback(async (file: File) => {
    if (!editor) return;

    const allowedTypes = [
        'audio/mpeg',
        'audio/mp3',
        'audio/wav',
        'audio/ogg',
        'audio/mp4',
        'audio/aac',
        'audio/webm',
    ];

    if (!allowedTypes.includes(file.type)) {
        throw new Error('Định dạng audio không được hỗ trợ.');
    }

    const url = await resolveUploadedUrl(file, 'audio');
    if (!url) {
        throw new Error('Máy chủ không trả về URL audio.');
    }

    editor.commands.setAudio({
        src: url,
        controls: true,
        autoplay: false,
        loop: false,
        muted: false,
        preload: 'metadata',
    });
}, [editor, resolveUploadedUrl]);

    const handleFileInput = useCallback(
        async (
            event: React.ChangeEvent<HTMLInputElement>,
            handler: (file: File) => Promise<void>,
        ) => {
            const input = event.currentTarget;
            const file = input.files?.[0];

            if (!file) return;

            try {
                await handler(file);
            } catch (uploadError) {
                console.error('[TipTapRichEditor] Upload failed:', uploadError);
                const message =
                    uploadError instanceof Error
                        ? uploadError.message
                        : 'Tải tệp lên thất bại. Vui lòng thử lại.';
                notifications.show({
                    title: t('notifications.error'),
                    message,
                    color: 'red',
                });
                if (onUploadError) {
                    onUploadError(uploadError);
                }
            } finally {
                input.value = '';
            }
        },
        [onUploadError],
    );

    const insertYoutube = useCallback(() => {
        if (!editor) return;
        const url = window.prompt(t('actions.insertYoutube') + ' (https://www.youtube.com/watch?v=...)');
        if (!url) return;

        editor.chain().focus().setYoutubeVideo({
            src: url,
            width: 640,
            height: 360,
        }).run();
    }, [editor, t]);

    const navigateToHeading = useCallback((id: string) => {
        const target = editor?.view.dom.querySelector<HTMLElement>(
            `[data-toc-id="${CSS.escape(id)}"], #${CSS.escape(id)}`,
        );

        target?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        target?.classList.add('tiptap-toc-highlight');
        window.setTimeout(() => target?.classList.remove('tiptap-toc-highlight'), 1200);
    }, [editor]);

    const characterCount = editor?.storage.characterCount.characters() ?? 0;
    const wordCount = editor?.storage.characterCount.words() ?? 0;

    if (!editor) {
        return (
            <Stack gap="xs" w="100%" className={`${className} w-full!`}>
                {label && <AppText fw={500} size="sm">{label}</AppText>}
                <SectionCard>
                    <FeedbackAlert
                        color="blue"
                        icon={<Icon name="infoCircle" size={18} />}
                        title={t("validation.richTextEditorNotReadyTitle")}
                    >
                        {t("validation.richTextEditorNotReady")}
                    </FeedbackAlert>
                </SectionCard>
            </Stack>
        );
    }

    return (
        <Stack gap={0.5} className={className}>
            {label && (
                <AppText fw={600} size="sm">
                    {label}
                    {required && <AppText component="span" c="red"> *</AppText>}
                </AppText>
            )}

            {description && <AppText size="xs" c="dimmed">{description}</AppText>}

            <RichTextEditor
                editor={editor}
                variant="default"
                className="tiptap-rich-editor"
                styles={{
                    root: {
                        overflow: 'hidden',
                        borderColor: error ? 'var(--mantine-color-error)' : undefined,
                    },
                    content: {
                        minHeight,
                        maxHeight,
                        overflowY: maxHeight ? 'auto' : undefined,
                    },
                }}
            >
                {!disabled && !readOnly && (
                    <RichTextEditor.Toolbar sticky stickyOffset={0}>
                        <EditorToolbar
                            editor={editor}
                            mode={toolbar}
                            onImage={() => imageInputRef.current?.click()}
                            onPdf={() => pdfInputRef.current?.click()}
                            onAudio={() => audioInputRef.current?.click()}
                            onUploadFile={resolveUploadedUrl}
                            onSpecialCharacter={() => setSpecialCharacterOpened(true)}
                            onEmoji={() => setEmojiOpened(true)}
                        />
                    </RichTextEditor.Toolbar>
                )}
                <RichTextEditor.Content />
            </RichTextEditor>

            <input
                ref={imageInputRef}
                type="file"
                accept="image/*"
                hidden
                onChange={(event) => void handleFileInput(event, insertImage)}
            />

            <input
                ref={audioInputRef}
                type="file"
                accept="audio/*"
                hidden
                onChange={(event) =>
                    void handleFileInput(event, insertAudio)
                }
            />

            <input
                ref={pdfInputRef}
                type="file"
                accept="application/pdf,.pdf"
                hidden
                onChange={(event) => void handleFileInput(event, insertPdf)}
            />

            {showTableOfContents && (
                <EditorTableOfContents
                    anchors={tocAnchors}
                    onNavigate={navigateToHeading}
                />
            )}

            {showFooter && (
                <Group justify="space-between">
                    <AppText size="xs" c="dimmed">
                        {readOnly ? t('input.labels.readOnly') : disabled ? t('input.labels.disabled') : t('input.labels.richTextEditor')}
                    </AppText>

                    <Group gap="md">
                        {showWordCount && (
                            <AppText size="xs" c="dimmed">{wordCount} {t('input.labels.words')}</AppText>
                        )}
                        {showCharacterCount && (
                            <AppText size="xs" c={maxLength && characterCount >= maxLength ? 'red' : 'dimmed'}>
                                {characterCount}{maxLength ? ` / ${maxLength}` : ''} {t('input.labels.characters')}
                            </AppText>
                        )}
                    </Group>
                </Group>
            )}

            {error && <AppText size="xs" c="red">{error}</AppText>}

            <SpecialCharacterDialog
                opened={specialCharacterOpened}
                onClose={() => setSpecialCharacterOpened(false)}
                onSelect={(character) => editor.chain().focus().insertContent(character).run()}
            />

            <EmojiPickerDialog
                opened={emojiOpened}
                onClose={() => setEmojiOpened(false)}
                onSelect={(emoji) => editor.chain().focus().insertContent(emoji).run()}
            />

            <Box display="none">
                <button type="button" onClick={insertYoutube}>{t('actions.insertYoutube')}</button>
            </Box>
        </Stack>
    );
}
