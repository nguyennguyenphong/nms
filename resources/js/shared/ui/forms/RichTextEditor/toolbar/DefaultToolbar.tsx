import {
    RichTextEditor,
} from '@mantine/tiptap';

import FormattingToolbar from '@/shared/ui/forms/RichTextEditor/toolbar/FormattingToolbar';
import InsertToolbar from '@/shared/ui/forms/RichTextEditor/toolbar/InsertToolbar';
import TableToolbar from '@/shared/ui/forms/RichTextEditor/toolbar/TableToolbar';

import type {
    RichTextEditorToolbarPreset,
} from '@/shared/ui/forms/RichTextEditor/types';

interface DefaultToolbarProps {
    preset: RichTextEditorToolbarPreset;
    sticky?: boolean;
    stickyOffset?: number | string;
    enableImageUpload?: boolean;
}

export default function DefaultToolbar({
    preset,
    sticky = false,
    stickyOffset = 0,
    enableImageUpload,
}: DefaultToolbarProps) {
    if (preset === 'none') {
        return null;
    }

    return (
        <RichTextEditor.Toolbar
            sticky={sticky}
            stickyOffset={stickyOffset}
            className="app-rich-text-editor__toolbar"
        >
            <FormattingToolbar preset={preset} />

            {preset !== 'minimal' && (
                <>
                    <InsertToolbar enableImageUpload={enableImageUpload} />
                    <TableToolbar />
                </>
            )}
        </RichTextEditor.Toolbar>
    );
}
