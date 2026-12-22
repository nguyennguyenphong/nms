import { ColorInput, type ColorInputProps } from '@mantine/core';

const DEFAULT_COLOR_SWATCHES = [
    '#1f2937',
    '#228be6',
    '#0ca678',
    '#f59f00',
    '#e03131',
    '#7950f2',
    '#d9480f',
    '#000000',
];

export default function ColorField({
    format = 'hex',
    swatches = DEFAULT_COLOR_SWATCHES,
    ...props
}: ColorInputProps) {
    return (
        <ColorInput
            format={format}
            swatches={swatches}
            radius="md"
            size="sm"
            {...props}
        />
    );
}
