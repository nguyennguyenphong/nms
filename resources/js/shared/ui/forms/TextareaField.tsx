import { Textarea, type TextareaProps } from '@mantine/core';

export default function TextareaField(props: TextareaProps) {
    return <Textarea radius="md" size="md" autosize minRows={3} {...props} />;
}
