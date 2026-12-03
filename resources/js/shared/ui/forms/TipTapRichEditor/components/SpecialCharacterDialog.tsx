import { useState } from 'react';
import {
    Button,
    Grid,
    Group,
    Modal,
    Stack,
    Text,
} from '@mantine/core';

const CHARACTER_GROUPS = {
    'Dấu câu': ['—', '–', '…', '‘', '’', '“', '”', '•', '·', '§', '¶'],
    'Toán học': ['±', '×', '÷', '≠', '≈', '≤', '≥', '∞', '√', '∑', '∏'],
    'Tiền tệ': ['₫', '$', '€', '£', '¥', '₹', '₩'],
    'Hy Lạp': ['α', 'β', 'γ', 'δ', 'ε', 'θ', 'λ', 'μ', 'π', 'σ', 'Ω'],
    'Mũi tên': ['←', '↑', '→', '↓', '↔', '⇒', '⇔', '➜'],
    'Khác': ['©', '®', '™', '°', '℃', '№', '†', '‡', '✓', '✦'],
} as const;

interface SpecialCharacterDialogProps {
    opened: boolean;
    onClose: () => void;
    onSelect: (character: string) => void;
}

export default function SpecialCharacterDialog({
    opened,
    onClose,
    onSelect,
}: SpecialCharacterDialogProps) {
    const [activeGroup, setActiveGroup] =
        useState<keyof typeof CHARACTER_GROUPS>('Dấu câu');

    return (
        <Modal
            opened={opened}
            onClose={onClose}
            title="Ký tự đặc biệt"
            centered
            size="lg"
        >
            <Stack gap="md">
                <Group gap="xs">
                    {Object.keys(CHARACTER_GROUPS).map((group) => (
                        <Button
                            key={group}
                            size="xs"
                            variant={activeGroup === group ? 'filled' : 'light'}
                            onClick={() =>
                                setActiveGroup(
                                    group as keyof typeof CHARACTER_GROUPS,
                                )
                            }
                        >
                            {group}
                        </Button>
                    ))}
                </Group>

                <Text size="xs" c="dimmed">
                    Chọn ký tự để chèn tại vị trí con trỏ trong nội dung.
                </Text>

                <Grid>
                    {CHARACTER_GROUPS[activeGroup].map((character) => (
                        <Grid.Col span={2} key={character}>
                            <Button
                                fullWidth
                                variant="default"
                                size="lg"
                                onClick={() => {
                                    onSelect(character);
                                    onClose();
                                }}
                            >
                                {character}
                            </Button>
                        </Grid.Col>
                    ))}
                </Grid>
            </Stack>
        </Modal>
    );
}
