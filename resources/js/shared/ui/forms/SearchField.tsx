import { TextInput, type TextInputProps } from '@mantine/core';
import { useDebouncedValue } from '@mantine/hooks';
import { IconSearch } from '@tabler/icons-react';
import { useEffect, useState } from 'react';

interface SearchFieldProps extends Omit<TextInputProps, 'onChange' | 'value'> {
    onSearch: (value: string) => void;
    initialValue?: string;
    debounceMs?: number;
}

export default function SearchField({
    onSearch,
    initialValue = '',
    debounceMs = 300,
    ...props
}: SearchFieldProps) {
    const [value, setValue] = useState(initialValue);
    const [debouncedValue] = useDebouncedValue(value, debounceMs);

    useEffect(() => {
        onSearch(debouncedValue.trim());
    }, [debouncedValue, onSearch]);

    return (
        <TextInput
            {...props}
            value={value}
            onChange={(event) => setValue(event.currentTarget.value)}
            leftSection={<IconSearch size={16} />}
            radius="md"
            type="search"
        />
    );
}
