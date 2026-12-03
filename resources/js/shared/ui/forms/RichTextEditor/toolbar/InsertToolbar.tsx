import {
    useRef,
} from 'react';

import {
    RichTextEditor,
} from '@mantine/tiptap';

import Tooltip from '@/shared/ui/overlays/Tooltip';
import { Icon } from '@/shared/ui/icons/Icon';

interface InsertToolbarProps {
    enableImageUpload?: boolean;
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
            position="top"
            withArrow
            openDelay={400}
            withinPortal
        >
            {children}
        </Tooltip>
    );
}

export default function InsertToolbar({
    enableImageUpload = false,
}: InsertToolbarProps) {
    const fileInputRef = useRef<HTMLInputElement>(null);

    return (
        <>
            <RichTextEditor.ControlsGroup>
                <ToolbarTooltip label="Chèn hoặc chỉnh sửa liên kết">
                    <RichTextEditor.Link />
                </ToolbarTooltip>

                <ToolbarTooltip label="Xóa liên kết">
                    <RichTextEditor.Unlink />
                </ToolbarTooltip>

                <ToolbarTooltip label="Chèn đường kẻ ngang">
                    <RichTextEditor.Hr />
                </ToolbarTooltip>
            </RichTextEditor.ControlsGroup>

            {enableImageUpload && (
                <RichTextEditor.ControlsGroup>
                    <ToolbarTooltip label="Chèn hình ảnh">
                        <RichTextEditor.Control
                            aria-label="Chèn hình ảnh"
                            title="Chèn hình ảnh"
                            onClick={() => fileInputRef.current?.click()}
                        >
                            <Icon name="photo" size={16} stroke={1.5} />
                        </RichTextEditor.Control>
                    </ToolbarTooltip>

                    <input
                        ref={fileInputRef}
                        type="file"
                        accept="image/*"
                        hidden
                    />
                </RichTextEditor.ControlsGroup>
            )}
        </>
    );
}
