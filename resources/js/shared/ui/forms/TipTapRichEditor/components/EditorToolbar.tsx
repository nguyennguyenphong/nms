import { useState } from 'react';
import SelectField from '@/shared/ui/forms/SelectField';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import {
    ActionIcon,
    ColorInput,
    Divider,
    Group,
} from '@mantine/core';
import type { Editor } from '@tiptap/react';
import EditorInsertModal, {
    type InsertModalKind,
    type LinkPayload,
} from '@/shared/ui/forms/TipTapRichEditor/components/EditorInsertModal';
import { Icon } from '@/shared/ui/icons/Icon';
import type { ImageAlign } from '@/shared/ui/forms/TipTapRichEditor/extensions/FigureImage';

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
    onClick?: () => void;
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

    const isFigureActive = editor.isActive('figureImage');
    const isImageActive = editor.isActive('image');
    const isAnyImageSelected = isFigureActive || isImageActive;
    const activeImageType = isFigureActive ? 'figureImage' : 'image';

    const handleEditImageAlt = () => {
        const currentAlt =
            (editor.getAttributes(activeImageType).alt as string | undefined) ??
            '';
        const nextAlt = window.prompt(
            'Nhập mô tả ảnh (alt) cho SEO & hỗ trợ đọc màn hình:',
            currentAlt,
        );
        if (nextAlt !== null) {
            editor
                .chain()
                .focus()
                .updateAttributes(activeImageType, { alt: nextAlt.trim() })
                .run();
        }
    };

    const handleEditImageCaption = () => {
        if (!isFigureActive) return;
        const currentCaption =
            (editor.getAttributes('figureImage').caption as
                | string
                | undefined) ?? '';
        const nextCaption = window.prompt(
            'Nhập chú thích ảnh (caption / nguồn ảnh):',
            currentCaption,
        );
        if (nextCaption !== null) {
            editor
                .chain()
                .focus()
                .updateAttributes('figureImage', {
                    caption: nextCaption.trim(),
                })
                .run();
        }
    };

    const handleSetImageAlign = (align: ImageAlign) => {
        if (isFigureActive) {
            editor
                .chain()
                .focus()
                .updateAttributes('figureImage', { align })
                .run();
            return;
        }

        const styleMap: Record<ImageAlign, string> = {
            left: 'float: left; margin: 0.25rem 1.25rem 0.75rem 0; width: 45%; height: auto;',
            center: 'display: block; margin: 1rem auto; width: auto; max-width: 100%; height: auto;',
            right: 'float: right; margin: 0.25rem 0 0.75rem 1.25rem; width: 45%; height: auto;',
            full: 'display: block; margin: 1rem auto; width: 100%; height: auto;',
        };

        editor
            .chain()
            .focus()
            .updateAttributes('image', { style: styleMap[align] })
            .run();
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
                <Tool
                    label="Hoàn tác"
                    disabled={!editor.can().undo()}
                    onClick={() => editor.chain().focus().undo().run()}
                >
                    <Icon name="arrowBackUp" size={17} />
                </Tool>
                <Tool
                    label="Làm lại"
                    disabled={!editor.can().redo()}
                    onClick={() => editor.chain().focus().redo().run()}
                >
                    <Icon name="arrowForwardUp" size={17} />
                </Tool>

                {full && (
                    <>
                        <Tool
                            label="Xóa định dạng"
                            onClick={handleClearFormatting}
                        >
                            <Icon name="clearFormatting" size={17} />
                        </Tool>
                        <Tool
                            label="Hiển thị ký tự ẩn"
                            active={showInvisible}
                            onClick={handleToggleInvisibleCharacters}
                        >
                            <Icon name="pilcrow" size={17} />
                        </Tool>
                    </>
                )}

                <Divider orientation="vertical" />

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
                                leftSection={<Icon name="lineHeight" size={14} />}
                                onChange={(lh) => {
                                    if (lh)
                                        editor.chain().focus().setLineHeight(lh).run();
                                }}
                            />
                        </div>
                    </Tooltip>
                )}

                <Divider orientation="vertical" />

                <Tool
                    label="In đậm"
                    active={editor.isActive('bold')}
                    onClick={() => editor.chain().focus().toggleBold().run()}
                >
                    <Icon name="bold" size={17} />
                </Tool>
                <Tool
                    label="In nghiêng"
                    active={editor.isActive('italic')}
                    onClick={() => editor.chain().focus().toggleItalic().run()}
                >
                    <Icon name="italic" size={17} />
                </Tool>
                <Tool
                    label="Gạch chân"
                    active={editor.isActive('underline')}
                    onClick={() => editor.chain().focus().toggleUnderline().run()}
                >
                    <Icon name="underline" size={17} />
                </Tool>
                <Tool
                    label="Gạch ngang"
                    active={editor.isActive('strike')}
                    onClick={() => editor.chain().focus().toggleStrike().run()}
                >
                    <Icon name="strikethrough" size={17} />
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
                            <Icon name="superscript" size={17} />
                        </Tool>
                        <Tool
                            label="Chỉ số dưới"
                            active={editor.isActive('subscript')}
                            onClick={() =>
                                editor.chain().focus().toggleSubscript().run()
                            }
                        >
                            <Icon name="subscript" size={17} />
                        </Tool>
                        <Tool
                            label="Highlight"
                            active={editor.isActive('highlight')}
                            onClick={() =>
                                editor.chain().focus().toggleHighlight().run()
                            }
                        >
                            <Icon name="highlight" size={17} />
                        </Tool>
                    </>
                )}

                <Divider orientation="vertical" />

                <Tooltip label="Màu chữ">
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
                </Tooltip>

                {full && (
                    <Tooltip label="Màu nền">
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
                    </Tooltip>
                )}

                <Divider orientation="vertical" />

                <Tool
                    label="Căn trái"
                    active={editor.isActive({ textAlign: 'left' })}
                    onClick={() =>
                        editor.chain().focus().setTextAlign('left').run()
                    }
                >
                    <Icon name="alignLeft" size={17} />
                </Tool>
                <Tool
                    label="Căn giữa"
                    active={editor.isActive({ textAlign: 'center' })}
                    onClick={() =>
                        editor.chain().focus().setTextAlign('center').run()
                    }
                >
                    <Icon name="alignCenter" size={17} />
                </Tool>
                <Tool
                    label="Căn phải"
                    active={editor.isActive({ textAlign: 'right' })}
                    onClick={() =>
                        editor.chain().focus().setTextAlign('right').run()
                    }
                >
                    <Icon name="alignRight" size={17} />
                </Tool>
                {full && (
                    <Tool
                        label="Căn đều"
                        active={editor.isActive({ textAlign: 'justify' })}
                        onClick={() =>
                            editor.chain().focus().setTextAlign('justify').run()
                        }
                    >
                        <Icon name="alignJustified" size={17} />
                    </Tool>
                )}

                <Divider orientation="vertical" />

                <Tool
                    label="Danh sách"
                    active={editor.isActive('bulletList')}
                    onClick={() =>
                        editor.chain().focus().toggleBulletList().run()
                    }
                >
                    <Icon name="list" size={17} />
                </Tool>
                <Tool
                    label="Danh sách đánh số"
                    active={editor.isActive('orderedList')}
                    onClick={() =>
                        editor.chain().focus().toggleOrderedList().run()
                    }
                >
                    <Icon name="listNumbers" size={17} />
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
                            <Icon name="checkbox" size={17} />
                        </Tool>
                        <Tool
                            label="Trích dẫn"
                            active={editor.isActive('blockquote')}
                            onClick={() =>
                                editor.chain().focus().toggleBlockquote().run()
                            }
                        >
                            <Icon name="blockquote" size={17} />
                        </Tool>
                        <Tool
                            label="Khối mã"
                            active={editor.isActive('codeBlock')}
                            onClick={() =>
                                editor.chain().focus().toggleCodeBlock().run()
                            }
                        >
                            <Icon name='code' size={17} />
                        </Tool>
                        <Tool
                            label="Khối thu gọn"
                            active={editor.isActive('details')}
                            onClick={() =>
                                editor.chain().focus().setDetails().run()
                            }
                        >
                            <Icon name="layoutSidebarRightCollapse" size={17} />
                        </Tool>
                        <Tool
                            label="Đường phân cách"
                            onClick={() =>
                                editor.chain().focus().setHorizontalRule().run()
                            }
                        >
                            <Icon name="minus" size={17} />
                        </Tool>
                    </>
                )}

                <Divider orientation="vertical" />

                <Tool
                    label="Liên kết"
                    active={editor.isActive('link')}
                    onClick={() => setModalKind('link')}
                >
                    <Icon name="link" size={17} />
                </Tool>

                {full && (
                    <>
                        <Tool label="Chèn ảnh" onClick={onImage}>
                            <Icon name="photo" size={17} />
                        </Tool>
                        {isAnyImageSelected && (
                            <>
                                <Divider orientation="vertical" />
                                <Tool
                                    label="Sửa mô tả ảnh (Alt)"
                                    onClick={handleEditImageAlt}
                                >
                                    <Icon name="typography" size={17} />
                                </Tool>
                                {isFigureActive && (
                                    <Tool
                                        label="Sửa chú thích ảnh (Caption)"
                                        onClick={handleEditImageCaption}
                                    >
                                        <Icon name="fileText" size={17} />
                                    </Tool>
                                )}
                                <Tool
                                    label="Ảnh căn trái"
                                    onClick={() => handleSetImageAlign('left')}
                                >
                                    <Icon name="alignLeft" size={17} />
                                </Tool>
                                <Tool
                                    label="Ảnh căn giữa"
                                    onClick={() => handleSetImageAlign('center')}
                                >
                                    <Icon name="alignCenter" size={17} />
                                </Tool>
                                <Tool
                                    label="Ảnh căn phải"
                                    onClick={() => handleSetImageAlign('right')}
                                >
                                    <Icon name="alignRight" size={17} />
                                </Tool>
                                <Tool
                                    label="Ảnh rộng 100%"
                                    onClick={() => handleSetImageAlign('full')}
                                >
                                    <Icon name="maximize" size={17} />
                                </Tool>
                                <Tool
                                    label="Xóa ảnh"
                                    onClick={() =>
                                        editor.chain().focus().deleteSelection().run()
                                    }
                                >
                                    <Icon name="trash" size={17} />
                                </Tool>
                            </>
                        )}

                        <Tool
                            label="Chèn âm thanh"
                            onClick={() => {
                                if (onAudio) onAudio();
                                else setModalKind('audio');
                            }}
                        >
                            <Icon name="volume" size={17} />
                        </Tool>
                        <Tool
                            label="Nhúng Video"
                            onClick={() => {
                                if (onVideoEmbed) onVideoEmbed();
                                else setModalKind('video');
                            }}
                        >
                            <Icon name="video" size={17} />
                        </Tool>
                        <Tool label="Chèn PDF" onClick={onPdf}>
                            <Icon name="fileTypePdf" size={17} />
                        </Tool>
                        <Tool
                            label="Đính kèm tệp"
                            onClick={() => {
                                if (onAttachment) onAttachment();
                                else setModalKind('attachment');
                            }}
                        >
                            <Icon name="paperclip" size={17} />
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
                            <Icon name="table" size={17} />
                        </Tool>
                        {full && editor.isActive('table') && (
                            <>
                                <Divider orientation="vertical" />
                                <Tool
                                    label="Thêm cột sau"
                                    onClick={() => editor.chain().focus().addColumnAfter().run()}
                                >
                                    <Icon name="columnInsertRight" size={17} />
                                </Tool>
                                <Tool
                                    label="Thêm cột trước"
                                    onClick={() => editor.chain().focus().addColumnBefore().run()}
                                >
                                    <Icon name="columnInsertLeft" size={17} />
                                </Tool>
                                <Tool
                                    label="Xóa cột"
                                    onClick={() => editor.chain().focus().deleteColumn().run()}
                                >
                                    <Icon name="columnRemove" size={17} />
                                </Tool>
                                <Tool
                                    label="Thêm dòng sau"
                                    onClick={() => editor.chain().focus().addRowAfter().run()}
                                >
                                    <Icon name="rowInsertBottom" size={17} />
                                </Tool>
                                <Tool
                                    label="Thêm dòng trước"
                                    onClick={() => editor.chain().focus().addRowBefore().run()}
                                >
                                    <Icon name="rowInsertTop" size={17} />
                                </Tool>
                                <Tool
                                    label="Xóa dòng"
                                    onClick={() => editor.chain().focus().deleteRow().run()}
                                >
                                    <Icon name="rowRemove" size={17} />
                                </Tool>
                                <Tool
                                    label="Gộp / Tách ô"
                                    onClick={() => editor.chain().focus().mergeOrSplit().run()}
                                >
                                    <Icon name="gitPullRequest" size={17} />
                                </Tool>
                                <Tool
                                    label="Bật/tắt hàng tiêu đề"
                                    onClick={() => editor.chain().focus().toggleHeaderRow().run()}
                                >
                                    <Icon name="tableRow" size={17} />
                                </Tool>
                                <Tool
                                    label="Xóa bảng"
                                    onClick={() => editor.chain().focus().deleteTable().run()}
                                >
                                    <Icon name="trash" size={17} />
                                </Tool>
                            </>
                        )}
                        {onMath && (
                            <Tool label="Công thức toán" onClick={onMath}>
                                <Icon name="math" size={17} />
                            </Tool>
                        )}
                        {onMention && (
                            <Tool label="Nhắc đến (@)" onClick={onMention}>
                                <Icon name="at" size={17} />
                            </Tool>
                        )}
                        <Tool
                            label="Ký tự đặc biệt"
                            onClick={onSpecialCharacter}
                        >
                            <Icon name="typography" size={17} />
                        </Tool>
                        <Tool label="Emoji" onClick={onEmoji}>
                            <Icon name="moodSmile" size={17} />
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
