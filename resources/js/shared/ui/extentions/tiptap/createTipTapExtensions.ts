import StarterKit from '@tiptap/starter-kit';

import Image from '@tiptap/extension-image';
import Audio from '@tiptap/extension-audio';
import Youtube from '@tiptap/extension-youtube';
import { Twitch } from '@tiptap/extension-twitch';
import Highlight from '@tiptap/extension-highlight';
import TextAlign from '@tiptap/extension-text-align';
import { TextStyleKit } from '@tiptap/extension-text-style';
import { Superscript } from '@tiptap/extension-superscript';
import { Subscript } from '@tiptap/extension-subscript';
import Emoji, { gitHubEmojis } from '@tiptap/extension-emoji';

import TaskList from '@tiptap/extension-task-list';
import TaskItem from '@tiptap/extension-task-item';

import Typography from '@tiptap/extension-typography';
import FileHandler from '@tiptap/extension-file-handler';
import Mention from '@tiptap/extension-mention';

import {
    CharacterCount,
    Focus,
    Placeholder,
} from '@tiptap/extensions';

import { TableOfContents } from '@tiptap/extension-table-of-contents';

import { TableKit } from '@tiptap/extension-table';
import CodeBlockLowlight from '@tiptap/extension-code-block-lowlight';
import { common, createLowlight } from 'lowlight';

const lowlight = createLowlight(common);

import {
    Details,
    DetailsContent,
    DetailsSummary,
} from '@tiptap/extension-details';

import { Mathematics } from '@tiptap/extension-mathematics';
import InvisibleCharacters from '@tiptap/extension-invisible-characters';
import { UniqueID } from '@tiptap/extension-unique-id';

import type { Extensions } from '@tiptap/react';
import type { SuggestionOptions } from '@tiptap/suggestion';

import PdfEmbed from './extensions/PdfEmbed';
import FileAttachment from './extensions/FileAttachment';

export interface TocAnchor {
    id: string;
    textContent: string;
    level: number;
    originalLevel: number;
    isActive: boolean;
}

export interface CreateTipTapExtensionsOptions {
    placeholder?: string;
    maxLength?: number;
    twitchParent?: string;
    onTocUpdate?: (anchors: TocAnchor[]) => void;
    onDropFiles?: (files: File[], pos: number) => void;
    onPasteFiles?: (files: File[], htmlContent?: string) => void;
    mentionSuggestion?: Omit<SuggestionOptions, 'editor'>;
}

export function createTipTapExtensions(
    options: CreateTipTapExtensionsOptions = {},
): Extensions {
    const extensions: Extensions = [
        // 1. Core editor
        StarterKit.configure({
            codeBlock: false,
            heading: {
                levels: [1, 2, 3, 4, 5, 6],
            },
            link: {
                openOnClick: false,
                autolink: true,
                linkOnPaste: true,
                HTMLAttributes: {
                    target: '_blank',
                    rel: 'noopener noreferrer',
                },
            },
        }),

        // 2. Text styling
        TextStyleKit.configure({
            backgroundColor: {
                types: ['textStyle'],
            },
            color: {
                types: ['textStyle'],
            },
            fontFamily: {
                types: ['textStyle'],
            },
            fontSize: {
                types: ['textStyle'],
            },
            lineHeight: {
                types: ['textStyle'],
            },
        }),

        Highlight.configure({
            multicolor: true,
            HTMLAttributes: {
                class: 'tiptap-highlight',
            },
        }),

        TextAlign.configure({
            types: ['heading', 'paragraph', 'image'],
            alignments: ['left', 'center', 'right', 'justify'],
        }),

        Superscript,
        Subscript,

        // 3. Media embeds (Image, Audio, Youtube, Twitch)
        Image.configure({
            inline: false,
            allowBase64: false,
            HTMLAttributes: {
                class: 'tiptap-image',
                loading: 'lazy',
                decoding: 'async',
            },
            resize: {
                enabled: true,
                directions: [
                    'top',
                    'bottom',
                    'left',
                    'right',
                    'top-left',
                    'top-right',
                    'bottom-left',
                    'bottom-right',
                ],
                minWidth: 50,
                minHeight: 50,
                alwaysPreserveAspectRatio: true,
            },
        }),

        Audio.configure({
            inline: false,
            controls: true,
            autoplay: false,
            loop: false,
            muted: false,
            preload: 'metadata',
            allowBase64: false,
            disableRemotePlayback: false,
            HTMLAttributes: {
                class: 'tiptap-audio',
                controls: true,
                preload: 'metadata',
            },
        }),

        Youtube.configure({
            inline: false,
            width: 640,
            height: 360,
            controls: true,
            allowFullscreen: true,
            autoplay: false,
            ccLanguage: 'vi',
            ccLoadPolicy: false,
            disableKBcontrols: false,
            enableIFrameApi: false,
            interfaceLanguage: 'vi',
            nocookie: true,
            modestBranding: true,
            HTMLAttributes: {
                class: 'tiptap-youtube',
                loading: 'lazy',
                referrerpolicy: 'strict-origin-when-cross-origin',
            },
        }),

        Twitch.configure({
            inline: false,
            width: 640,
            height: 360,
            allowFullscreen: true,
            autoplay: false,
            muted: false,
            parent: options.twitchParent ?? 'localhost',
            addPasteHandler: true,
            HTMLAttributes: {
                class: 'tiptap-twitch',
                loading: 'lazy',
            },
        }),

        // 4. Tables
        TableKit.configure({
            table: {
                resizable: true,
                HTMLAttributes: {
                    class: 'tiptap-table',
                },
            },
            tableCell: {
                HTMLAttributes: {
                    class: 'tiptap-table-cell',
                },
            },
            tableHeader: {
                HTMLAttributes: {
                    class: 'tiptap-table-header',
                },
            },
            tableRow: {
                HTMLAttributes: {
                    class: 'tiptap-table-row',
                },
            },
        }),

        // 5. Lists & Task list
        TaskList.configure({
            HTMLAttributes: {
                class: 'tiptap-task-list',
            },
        }),

        TaskItem.configure({
            nested: true,
            HTMLAttributes: {
                class: 'tiptap-task-item',
            },
            a11y: {
                checkboxLabel: (checked) =>
                    checked
                        ? 'Đánh dấu công việc chưa hoàn thành'
                        : 'Đánh dấu công việc đã hoàn thành',
            },
        }),

        // 6. Emoji
        Emoji.configure({
            enableEmoticons: true,
            emojis: gitHubEmojis,
            forceFallbackImages: true,
            HTMLAttributes: {
                class: 'tiptap-emoji',
            },
        }),

        // 7. Collapsible content
        Details.configure({
            persist: true,
            HTMLAttributes: {
                class: 'tiptap-details',
            },
        }),

        DetailsSummary.configure({
            HTMLAttributes: {
                class: 'tiptap-details-summary',
            },
        }),

        DetailsContent.configure({
            HTMLAttributes: {
                class: 'tiptap-details-content',
            },
        }),

        // 8. Mathematics & Typography
        Mathematics.configure({
            katexOptions: {
                throwOnError: false,
                strict: 'warn',
            },
        }),

        Typography,

        // 9. File handling (drag/drop & paste)
        FileHandler.configure({
            allowedMimeTypes: [
                'image/png',
                'image/jpeg',
                'image/webp',
                'image/gif',
                'audio/mpeg',
                'audio/mp3',
                'audio/wav',
                'audio/ogg',
                'application/pdf',
            ],
            onDrop: (currentEditor, files, pos) => {
                if (options.onDropFiles) {
                    options.onDropFiles(files, pos);
                    return;
                }
                console.info('Dropped files into editor:', {
                    count: files.length,
                    pos,
                    editorInstance: Boolean(currentEditor),
                });
            },
            onPaste: (currentEditor, files, htmlContent) => {
                if (options.onPasteFiles) {
                    options.onPasteFiles(files, htmlContent);
                    return;
                }
                console.info('Pasted files into editor:', {
                    count: files.length,
                    hasHtml: Boolean(htmlContent),
                    editorInstance: Boolean(currentEditor),
                });
            },
        }),

        // 10. Editor utilities
        Focus.configure({
            className: 'has-focus',
            mode: 'deepest',
        }),

        UniqueID.configure({
            types: [
                'paragraph',
                'heading',
                'codeBlock',
                'blockquote',
                'bulletList',
                'orderedList',
                'taskList',
                'image',
                'audio',
                'table',
                'details',
                'youtube',
                'twitch',
                'pdfEmbed',
                'fileAttachment',
            ],
        }),

        InvisibleCharacters.configure({
            visible: false,
        }),

        Placeholder.configure({
            placeholder: ({ node }) => {
                if (node.type.name === 'detailsSummary') {
                    return 'Tiêu đề mục thu gọn...';
                }
                return options.placeholder ?? 'Bắt đầu soạn thảo nội dung...';
            },
        }),

        CharacterCount.configure({
            limit: options.maxLength ?? null,
            autoTrim: false,
        }),

        TableOfContents.configure({
            onUpdate: (anchors) => {
                options.onTocUpdate?.(
                    anchors.map((anchor) => ({
                        id: anchor.id,
                        textContent: anchor.textContent,
                        level: anchor.level,
                        originalLevel: anchor.originalLevel,
                        isActive: anchor.isActive,
                    })),
                );
            },
        }),

        CodeBlockLowlight.configure({
            lowlight,
            defaultLanguage: 'plaintext',
            enableTabIndentation: true,
            tabSize: 4,
            HTMLAttributes: {
                class: 'hljs tiptap-code-block',
            },
        }),

        // 11. Custom NMS extensions
        PdfEmbed,
        FileAttachment,
    ];

    if (options.mentionSuggestion) {
        extensions.push(
            Mention.configure({
                HTMLAttributes: {
                    class: 'tiptap-mention',
                },
                suggestion: options.mentionSuggestion,
            }),
        );
    }

    return extensions;
}
