import { NavLink, Paper, Stack, Text } from '@mantine/core';
import type { TocAnchor } from '@/shared/ui/extentions/tiptap';

interface EditorTableOfContentsProps {
    anchors: TocAnchor[];
    onNavigate: (id: string) => void;
}

export default function EditorTableOfContents({
    anchors,
    onNavigate,
}: EditorTableOfContentsProps) {
    if (anchors.length === 0) {
        return (
            <Paper withBorder radius="md" p="sm">
                <Text size="xs" c="dimmed">
                    Thêm tiêu đề H1, H2 hoặc H3 để tạo mục lục.
                </Text>
            </Paper>
        );
    }

    return (
        <Paper withBorder radius="md" p="sm">
            <Stack gap={4}>
                <Text fw={600} size="sm">
                    Mục lục nội dung
                </Text>

                {anchors.map((anchor) => (
                    <NavLink
                        key={anchor.id}
                        label={anchor.textContent || 'Tiêu đề chưa đặt tên'}
                        active={anchor.isActive}
                        onClick={() => onNavigate(anchor.id)}
                        pl={8 + Math.max(0, anchor.level - 1) * 14}
                        py={4}
                    />
                ))}
            </Stack>
        </Paper>
    );
}
