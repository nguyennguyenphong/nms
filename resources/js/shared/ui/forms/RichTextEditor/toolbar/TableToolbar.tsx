import Tooltip from '@/shared/ui/overlays/Tooltip';
import {
    RichTextEditor,
} from '@mantine/tiptap';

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

export default function TableToolbar() {
    return (
        <>
            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="Chèn bảng">
                    <RichTextEditor.TableInsert />
                </ToolbarTooltip>

                <ToolbarTooltip label="Xóa bảng">
                    <RichTextEditor.TableDelete />
                </ToolbarTooltip>
            </RichTextEditor.ControlsGroup>

            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="Thêm cột bên trái">
                    <RichTextEditor.TableColumnBefore />
                </ToolbarTooltip>

                <ToolbarTooltip label="Thêm cột bên phải">
                    <RichTextEditor.TableColumnAfter />
                </ToolbarTooltip>

                <ToolbarTooltip label="Xóa cột">
                    <RichTextEditor.TableColumnDelete />
                </ToolbarTooltip>
            </RichTextEditor.ControlsGroup>

            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="Thêm hàng phía trên">
                    <RichTextEditor.TableRowBefore />
                </ToolbarTooltip>

                <ToolbarTooltip label="Thêm hàng phía dưới">
                    <RichTextEditor.TableRowAfter />
                </ToolbarTooltip>

                <ToolbarTooltip label="Xóa hàng">
                    <RichTextEditor.TableRowDelete />
                </ToolbarTooltip>
            </RichTextEditor.ControlsGroup>
        </>
    );
}
