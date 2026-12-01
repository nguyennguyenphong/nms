import { FileInput, type FileInputProps } from '@mantine/core';

export default function FileInputField(props: FileInputProps) {
    return <FileInput radius="md" clearable {...props} />;
}
