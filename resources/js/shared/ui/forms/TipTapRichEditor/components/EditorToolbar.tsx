import { useState } from 'react';
import SelectField from '@/shared/ui/forms/SelectField';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import {
    ActionIcon,
    ColorInput,
    Divider,
    Group,
} from '@mantine/core';
import {
    IconAlignCenter,
    IconAlignJustified,
    IconAlignLeft,
    IconAlignRight,
    IconArrowBackUp,
    IconArrowForwardUp,
    IconAt,
    IconBlockquote,
    IconBold,
    IconCheckbox,
    IconClearFormatting,
    IconCode,
    IconFileTypePdf,
    IconHighlight,
    IconItalic,
    IconLayoutSidebarRightCollapse,
    IconLineHeight,
    IconLink,
    IconList,
    IconListNumbers,
    IconMath,
    IconMinus,
    IconMoodSmile,
    IconPaperclip,
    IconPhoto,
    IconPilcrow,
    IconStrikethrough,
    IconSubscript,
    IconSuperscript,
    IconTable,
    IconUnderline,
    IconTypography,
    IconVideo,
    IconVolume,
} from '@tabler/icons-react';
import type { Editor } from '@tiptap/react';
import EditorInsertModal, {
    type InsertModalKind,
    type LinkPayload,
} from '@/shared/ui/forms/TipTapRichEditor/components/EditorInsertModal';

interface EditorToolbarProps {
    editor: Editor;
    mode: 'basic' | 'full';
    onImage: () => void;
    onPdf: () => void;
    onAudio?: () => void;
    onVideoEmbed?: () => void;
    onAttachment?: () => void;
    onUploadFile?: (
        file: File,
        kind: Exclude<InsertModalKind, 'link'>,
    ) => Promise<string>;
    onMath?: () => void;
    onMention?: () => void;
    onSpecialCharacter: () => void;
    onEmoji: () => void;
    maxFileSizeMb?: number;
}

interface ToolProps {
    label: string;
    active?: boolean;
    disabled?: boolean;
    onClick: () => void;
    children: React.ReactNode;
}

function Tool({
    label,
    active,
    disabled,
    onClick,
    children,
}: ToolProps) {
    return (
        <Tooltip label={label} withArrow>
            <ActionIcon
                type="button"
                variant={active ? 'light' : 'subtle'}
                color={active ? 'blue' : 'gray'}
                disabled={disabled}
                onClick={onClick}
                size="lg"
            >
                {children}
            </ActionIcon>
        </Tooltip>
    );
}

const BLOCK_OPTIONS = [
    { value: 'paragraph', label: 'Đoạn văn' },
    { value: 'h1', label: 'Tiêu đề 1' },
    { value: 'h2', label: 'Tiêu đề 2' },
    { value: 'h3', label: 'Tiêu đề 3' },
    { value: 'h4', label: 'Tiêu đề 4' },
    { value: 'h5', label: 'Tiêu đề 5' },
    { value: 'h6', label: 'Tiêu đề 6' },
];

const FONT_OPTIONS = [
    'Arial',
    'Inter',
    'Roboto',
    'Georgia',
    'Times New Roman',
    'Verdana',
    'Tahoma',
    'Helvetica',
    'serif',
    'sans-serif',
    'monospace',
];

const FONT_SIZE_OPTIONS = [
    '8px',
    '9px',
    '10px',
    '11px',
    '12px',
    '14px',
    '16px',
    '18px',
    '20px',
    '24px',
    '28px',
    '32px',
    '36px',
    '48px',
    '64px',
];

const LINE_HEIGHT_OPTIONS = ['1', '1.15', '1.35', '1.5', '1.75', '2'];

function getCurrentBlockValue(editor: Editor): string {
    for (let level = 1; level <= 6; level += 1) {
        if (editor.isActive('heading', { level })) {
            return `h${level}`;
        }
    }
    return 'paragraph';
}

export default function EditorToolbar({
    editor,
    mode,
    onImage,
    onPdf,
    onAudio,
    onVideoEmbed,
    onAttachment,
    onUploadFile,
    onMath,
    onMention,
    onSpecialCharacter,
    onEmoji,
    maxFileSizeMb,
}: EditorToolbarProps) {
    const full = mode === 'full';

    const currentBlock = getCurrentBlockValue(editor);
    const textStyleAttrs = editor.getAttributes('textStyle');
    const currentFont =
        (textStyleAttrs.fontFamily as string | undefined) ?? 'Arial';
    const currentFontSize =
        (textStyleAttrs.fontSize as string | undefined) ?? '14px';
    const currentLineHeight =
        (textStyleAttrs.lineHeight as string | undefined) ?? '1.5';
    const currentColor = (textStyleAttrs.color as string | undefined) ?? '';
    const currentBgColor =
        (textStyleAttrs.backgroundColor as string | undefined) ?? '';

    const [showInvisible, setShowInvisible] = useState(false);
    const [modalKind, setModalKind] = useState<InsertModalKind | null>(null);

    const handleToggleInvisibleCharacters = () => {
        const next = !showInvisible;
        setShowInvisible(next);

        const chain = editor.chain().focus();
        if (next && typeof chain.showInvisibleCharacters === 'function') {
            chain.showInvisibleCharacters().run();
        } else if (!next && typeof chain.hideInvisibleCharacters === 'function') {
            chain.hideInvisibleCharacters().run();
        } else if (typeof chain.toggleInvisibleCharacters === 'function') {
            chain.toggleInvisibleCharacters().run();
        }
    };

    const handleClearFormatting = () => {
        editor.chain().focus().unsetAllMarks().clearNodes().run();
    };

    const handleConfirmModalUrl = (
        kind: InsertModalKind,
        payload: LinkPayload,
    ) => {
        const { href, label, openInNewTab } = payload;

        if (kind === 'link') {
            const attrs = {
                href,
                target: openInNewTab ? '_blank' : null,
                rel: openInNewTab ? 'noopener noreferrer' : null,
            };

            const { from, to, empty } = editor.state.selection;
            if (label && empty) {
                editor
                    .chain()
                    .focus()
                    .insertContent({
                        type: 'text',
                        text: label,
                        marks: [{ type: 'link', attrs }],
                    })
                    .run();
                return;
            }

            if (label && !empty) {
                editor
                    .chain()
                    .focus()
                    .deleteRange({ from, to })
                    .insertContent({
                        type: 'text',
                        text: label,
                        marks: [{ type: 'link', attrs }],
                    })
                    .run();
                return;
            }

            editor
                .chain()
                .focus()
                .extendMarkRange('link')
                .setLink(attrs)
                .run();
            return;
        }

        if (kind === 'audio') {
            (
                editor.chain().focus() as unknown as {
                    setAudio?: (attrs: { src: string }) => { run: () => boolean };
                }
            )
                .setAudio?.({ src: href })
                ?.run();
            return;
        }

        if (kind === 'video') {
            const chain = editor.chain().focus() as unknown as {
                setYoutubeVideo?: (attrs: { src: string }) => { run: () => boolean };
                setTwitchVideo?: (attrs: { src: string }) => { run: () => boolean };
            };
            if (href.includes('twitch.tv')) {
                chain.setTwitchVideo?.({ src: href })?.run();
            } else {
                chain.setYoutubeVideo?.({ src: href })?.run();
            }
            return;
        }

        if (kind === 'attachment') {
            (
                editor.chain().focus() as unknown as {
                    setFileAttachment?: (attrs: {
                        src: string;
                        title?: string;
                    }) => { run: () => boolean };
                }
            )
                .setFileAttachment?.({ src: href, title: label })
                ?.run();
        }
    };

    const existingLinkHref =
        (editor.getAttributes('link').href as string | undefined) ?? '';

    const { from, to } = editor.state.selection;
    const selectedText =
        from !== to ? editor.state.doc.textBetween(from, to, ' ') : '';

    return (
        <>
            <Group gap={4} wrap="wrap" p="xs">
                {/* 1. Lịch sử & Tiện ích */}
                <Tool
                    label="Hoàn tác"
                    disabled={!editor.can().undo()}
                    onClick={() => editor.chain().focus().undo().run()}
                >
                    <IconArrowBackUp size={17} />
                </Tool>
                <Tool
                    label="Làm lại"
                    disabled={!editor.can().redo()}
                    onClick={() => editor.chain().focus().redo().run()}
                >
                    <IconArrowForwardUp size={17} />
                </Tool>

                {full && (
                    <>
                        <Tool
                            label="Xóa định dạng"
                            onClick={handleClearFormatting}
                        >
                            <IconClearFormatting size={17} />
                        </Tool>
                        <Tool
                            label="Hiển thị ký tự ẩn"
                            active={showInvisible}
                            onClick={handleToggleInvisibleCharacters}
                        >
                            <IconPilcrow size={17} />
                        </Tool>
                    </>
                )}

                <Divider orientation="vertical" />

                {/* 2. Kiểu đoạn & Typography */}
                <SelectField
                    size="xs"
                    w={125}
                    allowDeselect={false}
                    value={currentBlock}
                    data={BLOCK_OPTIONS}
                    onChange={(value) => {
                        if (value === 'paragraph') {
                            editor.chain().focus().setParagraph().run();
                        } else if (value) {
                            editor
                                .chain()
                                .focus()
                                .setHeading({
                                    level: Number(value.slice(1)) as
                                        | 1
                                        | 2
                                        | 3
                                        | 4
                                        | 5
                                        | 6,
                                })
                                .run();
                        }
                    }}
                />

                <SelectField
                    size="xs"
                    w={130}
                    searchable
                    allowDeselect={false}
                    value={currentFont}
                    data={FONT_OPTIONS}
                    onChange={(font) => {
                        if (font) editor.chain().focus().setFontFamily(font).run();
                    }}
                />

                <SelectField
                    size="xs"
                    w={82}
                    allowDeselect={false}
                    value={currentFontSize}
                    data={FONT_SIZE_OPTIONS}
                    onChange={(size) => {
                        if (size) editor.chain().focus().setFontSize(size).run();
                    }}
                />

                {full && (
                    <Tooltip label="Giãn dòng" withArrow>
                        <div>
                            <SelectField
                                size="xs"
                                w={84}
                                allowDeselect={false}
                                value={currentLineHeight}
                                data={LINE_HEIGHT_OPTIONS.map((lh) => ({
                                    value: lh,
                                    label: `${lh}x`,
                                }))}
                                leftSection={<IconLineHeight size={14} />}
                                onChange={(lh) => {
                                    if (lh)
                                        editor.chain().focus().setLineHeight(lh).run();
                                }}
                            />
                        </div>
                    </Tooltip>
                )}

                <Divider orientation="vertical" />

                {/* 3. Định dạng chữ */}
                <Tool
                    label="In đậm"
                    active={editor.isActive('bold')}
                    onClick={() => editor.chain().focus().toggleBold().run()}
                >
                    <IconBold size={17} />
                </Tool>
                <Tool
                    label="In nghiêng"
                    active={editor.isActive('italic')}
                    onClick={() => editor.chain().focus().toggleItalic().run()}
                >
                    <IconItalic size={17} />
                </Tool>
                <Tool
                    label="Gạch chân"
                    active={editor.isActive('underline')}
                    onClick={() => editor.chain().focus().toggleUnderline().run()}
                >
                    <IconUnderline size={17} />
                </Tool>
                <Tool
                    label="Gạch ngang"
                    active={editor.isActive('strike')}
                    onClick={() => editor.chain().focus().toggleStrike().run()}
                >
                    <IconStrikethrough size={17} />
                </Tool>

                {full && (
                    <>
                        <Tool
                            label="Chỉ số trên"
                            active={editor.isActive('superscript')}
                            onClick={() =>
                                editor.chain().focus().toggleSuperscript().run()
                            }
                        >
                            <IconSuperscript size={17} />
                        </Tool>
                        <Tool
                            label="Chỉ số dưới"
                            active={editor.isActive('subscript')}
                            onClick={() =>
                                editor.chain().focus().toggleSubscript().run()
                            }
                        >
                            <IconSubscript size={17} />
                        </Tool>
                        <Tool
                            label="Highlight"
                            active={editor.isActive('highlight')}
                            onClick={() =>
                                editor.chain().focus().toggleHighlight().run()
                            }
                        >
                            <IconHighlight size={17} />
                        </Tool>
                    </>
                )}

                <Divider orientation="vertical" />

                {/* 4. Màu sắc */}
                <ColorInput
                    size="xs"
                    w={86}
                    format="hex"
                    withEyeDropper={false}
                    value={currentColor}
                    swatches={[
                        '#000000',
                        '#343A40',
                        '#1971C2',
                        '#2F9E44',
                        '#E03131',
                        '#F08C00',
                        '#7950F2',
                    ]}
                    onChangeEnd={(color) => {
                        if (color) editor.chain().focus().setColor(color).run();
                        else editor.chain().focus().unsetColor().run();
                    }}
                />

                {full && (
                    <ColorInput
                        size="xs"
                        w={86}
                        format="hex"
                        withEyeDropper={false}
                        value={currentBgColor}
                        swatches={[
                            '#FFF3BF',
                            '#D0EBFF',
                            '#D3F9D8',
                            '#FFE3E3',
                            '#E5DBFF',
                        ]}
                        onChangeEnd={(color) => {
                            if (color)
                                editor.chain().focus().setBackgroundColor(color).run();
                            else
                                editor
                                    .chain()
                                    .focus()
                                    .unsetBackgroundColor()
                                    .run();
                        }}
                    />
                )}

                <Divider orientation="vertical" />

                {/* 5. Căn lề */}
                <Tool
                    label="Căn trái"
                    active={editor.isActive({ textAlign: 'left' })}
                    onClick={() =>
                        editor.chain().focus().setTextAlign('left').run()
                    }
                >
                    <IconAlignLeft size={17} />
                </Tool>
                <Tool
                    label="Căn giữa"
                    active={editor.isActive({ textAlign: 'center' })}
                    onClick={() =>
                        editor.chain().focus().setTextAlign('center').run()
                    }
                >
                    <IconAlignCenter size={17} />
                </Tool>
                <Tool
                    label="Căn phải"
                    active={editor.isActive({ textAlign: 'right' })}
                    onClick={() =>
                        editor.chain().focus().setTextAlign('right').run()
                    }
                >
                    <IconAlignRight size={17} />
                </Tool>
                {full && (
                    <Tool
                        label="Căn đều"
                        active={editor.isActive({ textAlign: 'justify' })}
                        onClick={() =>
                            editor.chain().focus().setTextAlign('justify').run()
                        }
                    >
                        <IconAlignJustified size={17} />
                    </Tool>
                )}

                <Divider orientation="vertical" />

                {/* 6. Danh sách & Khối cấu trúc */}
                <Tool
                    label="Danh sách"
                    active={editor.isActive('bulletList')}
                    onClick={() =>
                        editor.chain().focus().toggleBulletList().run()
                    }
                >
                    <IconList size={17} />
                </Tool>
                <Tool
                    label="Danh sách đánh số"
                    active={editor.isActive('orderedList')}
                    onClick={() =>
                        editor.chain().focus().toggleOrderedList().run()
                    }
                >
                    <IconListNumbers size={17} />
                </Tool>

                {full && (
                    <>
                        <Tool
                            label="Danh sách công việc"
                            active={editor.isActive('taskList')}
                            onClick={() =>
                                editor.chain().focus().toggleTaskList().run()
                            }
                        >
                            <IconCheckbox size={17} />
                        </Tool>
                        <Tool
                            label="Trích dẫn"
                            active={editor.isActive('blockquote')}
                            onClick={() =>
                                editor.chain().focus().toggleBlockquote().run()
                            }
                        >
                            <IconBlockquote size={17} />
                        </Tool>
                        <Tool
                            label="Khối mã"
                            active={editor.isActive('codeBlock')}
                            onClick={() =>
                                editor.chain().focus().toggleCodeBlock().run()
                            }
                        >
                            <IconCode size={17} />
                        </Tool>
                        <Tool
                            label="Khối thu gọn"
                            active={editor.isActive('details')}
                            onClick={() =>
                                editor.chain().focus().setDetails().run()
                            }
                        >
                            <IconLayoutSidebarRightCollapse size={17} />
                        </Tool>
                        <Tool
                            label="Đường phân cách"
                            onClick={() =>
                                editor.chain().focus().setHorizontalRule().run()
                            }
                        >
                            <IconMinus size={17} />
                        </Tool>
                    </>
                )}

                <Divider orientation="vertical" />

                {/* 7. Chèn liên kết, Media, Bảng & Ký tự */}
                <Tool
                    label="Liên kết"
                    active={editor.isActive('link')}
                    onClick={() => setModalKind('link')}
                >
                    <IconLink size={17} />
                </Tool>

                {full && (
                    <>
                        <Tool label="Chèn ảnh" onClick={onImage}>
                            <IconPhoto size={17} />
                        </Tool>
                        <Tool
                            label="Chèn âm thanh"
                            onClick={() => {
                                if (onAudio) onAudio();
                                else setModalKind('audio');
                            }}
                        >
                            <IconVolume size={17} />
                        </Tool>
                        <Tool
                            label="Nhúng Video"
                            onClick={() => {
                                if (onVideoEmbed) onVideoEmbed();
                                else setModalKind('video');
                            }}
                        >
                            <IconVideo size={17} />
                        </Tool>
                        <Tool label="Chèn PDF" onClick={onPdf}>
                            <IconFileTypePdf size={17} />
                        </Tool>
                        <Tool
                            label="Đính kèm tệp"
                            onClick={() => {
                                if (onAttachment) onAttachment();
                                else setModalKind('attachment');
                            }}
                        >
                            <IconPaperclip size={17} />
                        </Tool>
                        <Tool
                            label="Chèn bảng"
                            onClick={() =>
                                editor
                                    .chain()
                                    .focus()
                                    .insertTable({
                                        rows: 3,
                                        cols: 3,
                                        withHeaderRow: true,
                                    })
                                    .run()
                            }
                        >
                            <IconTable size={17} />
                        </Tool>
                        {onMath && (
                            <Tool label="Công thức toán" onClick={onMath}>
                                <IconMath size={17} />
                            </Tool>
                        )}
                        {onMention && (
                            <Tool label="Nhắc đến (@)" onClick={onMention}>
                                <IconAt size={17} />
                            </Tool>
                        )}
                        <Tool
                            label="Ký tự đặc biệt"
                            onClick={onSpecialCharacter}
                        >
                            <IconTypography size={17} />
                        </Tool>
                        <Tool label="Emoji" onClick={onEmoji}>
                            <IconMoodSmile size={17} />
                        </Tool>
                    </>
                )}
            </Group>

            <EditorInsertModal
                kind={modalKind}
                opened={modalKind !== null}
                onClose={() => setModalKind(null)}
                initialUrl={modalKind === 'link' ? existingLinkHref : ''}
                initialLabel={modalKind === 'link' ? selectedText : ''}
                hasExistingLink={editor.isActive('link')}
                onRemoveLink={() => editor.chain().focus().unsetLink().run()}
                onConfirmUrl={handleConfirmModalUrl}
                onUploadFile={onUploadFile}
                maxFileSizeMb={maxFileSizeMb}
            />
        </>
    );
}
