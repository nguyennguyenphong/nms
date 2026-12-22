import { JsonInput, type JsonInputProps } from '@mantine/core';

export default function JsonField({
    formatOnBlur = true,
    autosize = true,
    minRows = 6,
    maxRows = 14,
    ...props
}: JsonInputProps) {
    return (
        <JsonInput
            radius="md"
            size="sm"
            formatOnBlur={formatOnBlur}
            autosize={autosize}
            minRows={minRows}
            maxRows={maxRows}
            {...props}
        />
    );
}
