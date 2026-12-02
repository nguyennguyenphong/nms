import { Textarea, Text, type TextareaProps } from '@mantine/core';

interface TextareaFieldProps extends TextareaProps {
    value?: string;
    maxLength?: number;
}

export default function TextareaField(props: TextareaFieldProps) {
    const { value, maxLength } = props;
    return (
        <Textarea radius="md" size="sm" autosize minRows={5} bottomSection={
                <Text size="xs" c="dimmed">
                    {value ? value.length : 0}/{maxLength} characters
                </Text>
            } {...props} 
        />
    );
}
