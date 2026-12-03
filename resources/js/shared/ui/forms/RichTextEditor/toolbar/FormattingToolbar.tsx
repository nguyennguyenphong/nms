import {
    RichTextEditor,
} from '@mantine/tiptap';

import type {
    RichTextEditorToolbarPreset,
} from '@/shared/ui/forms/RichTextEditor/types';
import Tooltip from '@/shared/ui/overlays/Tooltip';

interface FormattingToolbarProps {
    preset: RichTextEditorToolbarPreset;
}

function ToolbarTooltip({
    label,
    children,
}: {
    label: string;
    children: React.ReactNode;
}) {
    return (
        <Tooltip
            label={label}
        >
            {children}
        </Tooltip>
    );
}

export default function FormattingToolbar({
    preset,
}: FormattingToolbarProps) {
    return (
        <>
            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="In đậm">
                    <RichTextEditor.Bold />
                </ToolbarTooltip>

                <ToolbarTooltip label="In nghiêng">
                    <RichTextEditor.Italic />
                </ToolbarTooltip>

                <ToolbarTooltip label="Gạch chân">
                    <RichTextEditor.Underline />
                </ToolbarTooltip>

                <ToolbarTooltip label="Gạch ngang chữ">
                    <RichTextEditor.Strikethrough />
                </ToolbarTooltip>

                {preset === 'full' && (
                    <ToolbarTooltip label="Xóa định dạng">
                        <RichTextEditor.ClearFormatting />
                    </ToolbarTooltip>
                )}
            </RichTextEditor.ControlsGroup>

            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="Tiêu đề cấp 1">
                    <RichTextEditor.H1 />
                </ToolbarTooltip>

                <ToolbarTooltip label="Tiêu đề cấp 2">
                    <RichTextEditor.H2 />
                </ToolbarTooltip>

                {preset !== 'minimal' && (
                    <ToolbarTooltip label="Tiêu đề cấp 3">
                        <RichTextEditor.H3 />
                    </ToolbarTooltip>
                )}
            </RichTextEditor.ControlsGroup>

            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="Danh sách dấu đầu dòng">
                    <RichTextEditor.BulletList />
                </ToolbarTooltip>

                <ToolbarTooltip label="Danh sách đánh số">
                    <RichTextEditor.OrderedList />
                </ToolbarTooltip>

                {preset === 'full' && (
                    <ToolbarTooltip label="Trích dẫn">
                        <RichTextEditor.Blockquote />
                    </ToolbarTooltip>
                )}
            </RichTextEditor.ControlsGroup>

            {preset === 'full' && (
                <RichTextEditor.ControlsGroup>
                    <ToolbarTooltip label="Căn trái">
                        <RichTextEditor.AlignLeft />
                    </ToolbarTooltip>

                    <ToolbarTooltip label="Căn giữa">
                        <RichTextEditor.AlignCenter />
                    </ToolbarTooltip>

                    <ToolbarTooltip label="Căn phải">
                        <RichTextEditor.AlignRight />
                    </ToolbarTooltip>

                    <ToolbarTooltip label="Căn đều hai bên">
                        <RichTextEditor.AlignJustify />
                    </ToolbarTooltip>
                </RichTextEditor.ControlsGroup>
            )}
        </>
    );
}
