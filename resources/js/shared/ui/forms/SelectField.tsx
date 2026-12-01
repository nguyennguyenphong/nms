import { Select, type SelectProps } from '@mantine/core';

export default function SelectField(props: SelectProps) {
    return <Select radius="md" size="sm" searchable {...props} />;
}
