
import {
    ActionIcon,
    Combobox,
    Group,
    Loader,
    Text,
    TextInput,
    type TextInputProps,
    useCombobox,
} from '@mantine/core';
import { IconX } from '@tabler/icons-react';
import {
    useMemo,
    useState,
    type ReactNode,
} from 'react';

export interface AppComboboxOption {
    value: string;
    label: string;
    description?: string;
    group?: string;
    disabled?: boolean;
    keywords?: string[];
    leftSection?: ReactNode;
    rightSection?: ReactNode;
}

export interface AppComboboxProps
    extends Omit<
        TextInputProps,
        | 'value'
        | 'defaultValue'
        | 'onChange'
        | 'onSelect'
    > {
    data: AppComboboxOption[];

    value?: string | null;
    defaultValue?: string | null;

    onChange?: (value: string | null) => void;

    searchable?: boolean;
    searchValue?: string;
    onSearchChange?: (value: string) => void;

    filterOptions?: boolean;

    clearable?: boolean;
    loading?: boolean;

    emptyMessage?: ReactNode;
    loadingMessage?: ReactNode;

    maxDropdownHeight?: number;
    dropdownWidth?: number | string;

    renderOption?: (
        option: AppComboboxOption,
        selected: boolean
    ) => ReactNode;

    onDropdownOpen?: () => void;
    onDropdownClose?: () => void;
}

function normalize(value: string): string {
    return value.trim().toLocaleLowerCase();
}

export default function AppCombobox({
    data,

    value,
    defaultValue = null,
    onChange,

    searchable = true,
    searchValue,
    onSearchChange,

    filterOptions = true,

    clearable = false,
    loading = false,

    emptyMessage = 'No results found',
    loadingMessage = 'Loading...',

    maxDropdownHeight = 280,
    dropdownWidth,

    renderOption,

    onDropdownOpen,
    onDropdownClose,

    placeholder = 'Select an option',
    disabled,
    readOnly,
    ...inputProps
}: AppComboboxProps) {
    const [internalValue, setInternalValue] =
        useState<string | null>(defaultValue);

    const [internalSearch, setInternalSearch] =
        useState('');

    const isControlled = value !== undefined;
    const selectedValue = isControlled
        ? value
        : internalValue;

    const isSearchControlled = searchValue !== undefined;
    const currentSearch = isSearchControlled
        ? searchValue
        : internalSearch;

    const selectedOption = useMemo(
        () => data.find(
            (item) => item.value === selectedValue
        ) ?? null,
        [data, selectedValue]
    );

    const setSearch = (nextValue: string) => {
        if (!isSearchControlled) {
            setInternalSearch(nextValue);
        }

        onSearchChange?.(nextValue);
    };

    const setValue = (nextValue: string | null) => {
        if (!isControlled) {
            setInternalValue(nextValue);
        }

        onChange?.(nextValue);
    };

    const combobox = useCombobox({
        onDropdownOpen: () => {
            onDropdownOpen?.();
        },
        onDropdownClose: () => {
            combobox.resetSelectedOption();
            onDropdownClose?.();
        },
    });

    const filteredData = useMemo(() => {
        if (!searchable || !filterOptions) {
            return data;
        }

        const query = normalize(currentSearch);

        if (!query) {
            return data;
        }

        return data.filter((item) => {
            const searchableText = [
                item.label,
                item.value,
                ...(item.keywords ?? []),
            ].join(' ');

            return normalize(searchableText).includes(query);
        });
    }, [data, currentSearch, searchable, filterOptions]);

    const groupedData = useMemo(() => {
        const groups = new Map<
            string,
            AppComboboxOption[]
        >();

        filteredData.forEach((item) => {
            const groupName = item.group ?? '';

            if (!groups.has(groupName)) {
                groups.set(groupName, []);
            }

            groups.get(groupName)!.push(item);
        });

        return Array.from(groups.entries());
    }, [filteredData]);

    const handleSelect = (nextValue: string) => {
        const option = data.find(
            (item) => item.value === nextValue
        );

        if (!option || option.disabled) {
            return;
        }

        setValue(nextValue);
        setSearch('');
        combobox.closeDropdown();
    };

    const handleClear = () => {
        setValue(null);
        setSearch('');
        combobox.resetSelectedOption();
    };

    const options = groupedData.map(
        ([groupName, items]) => {
            const optionElements = items.map((item) => {
                const selected =
                    item.value === selectedValue;

                return (
                    <Combobox.Option
                        key={item.value}
                        value={item.value}
                        disabled={item.disabled}
                        active={selected}
                    >
                        {renderOption ? (
                            renderOption(item, selected)
                        ) : (
                            <Group
                                gap="sm"
                                wrap="nowrap"
                                justify="space-between"
                            >
                                <Group
                                    gap="sm"
                                    wrap="nowrap"
                                    style={{ minWidth: 0 }}
                                >
                                    {item.leftSection}

                                    <div style={{ minWidth: 0 }}>
                                        <Text size="sm">
                                            {item.label}
                                        </Text>

                                        {item.description && (
                                            <Text
                                                size="xs"
                                                c="dimmed"
                                            >
                                                {item.description}
                                            </Text>
                                        )}
                                    </div>
                                </Group>

                                {item.rightSection}
                            </Group>
                        )}
                    </Combobox.Option>
                );
            });

            if (!groupName) {
                return optionElements;
            }

            return (
                <Combobox.Group
                    key={groupName}
                    label={groupName}
                >
                    {optionElements}
                </Combobox.Group>
            );
        }
    );

    const handleSearchChange = (
        nextValue: string
    ) => {
        setSearch(nextValue);
        combobox.openDropdown();
        combobox.updateSelectedOptionIndex();
    };

    const inputValue = searchable
        ? currentSearch || selectedOption?.label || ''
        : selectedOption?.label ?? '';

    return (
        <Combobox
            store={combobox}
            onOptionSubmit={handleSelect}
            position="bottom-start"
            width={dropdownWidth}
            shadow="md"
            withinPortal
        >
            <Combobox.Target>
                <TextInput
                    {...inputProps}
                    value={inputValue}
                    placeholder={placeholder}
                    disabled={disabled}
                    readOnly={readOnly || !searchable}
                    onChange={(event) =>
                        handleSearchChange(
                            event.currentTarget.value
                        )
                    }
                    onClick={() =>
                        combobox.openDropdown()
                    }
                    onFocus={() =>
                        combobox.openDropdown()
                    }
                    onBlur={() => {
                        combobox.closeDropdown();
                        setSearch('');
                    }}
                    rightSection={
                        loading ? (
                            <Loader size="xs" />
                        ) : clearable && selectedValue ? (
                            <ActionIcon
                                variant="subtle"
                                color="gray"
                                size="sm"
                                aria-label="Clear selection"
                                onMouseDown={(event) =>
                                    event.preventDefault()
                                }
                                onClick={handleClear}
                                disabled={disabled || readOnly}
                            >
                                <IconX size={14} />
                            </ActionIcon>
                        ) : (
                            <Combobox.Chevron />
                        )
                    }
                    rightSectionPointerEvents="all"
                />
            </Combobox.Target>

            <Combobox.Dropdown>
                <Combobox.Options
                    mah={maxDropdownHeight}
                    style={{ overflowY: 'auto' }}
                    onMouseDown={(event) =>
                        event.preventDefault()
                    }
                >
                    {loading ? (
                        <Combobox.Empty>
                            {loadingMessage}
                        </Combobox.Empty>
                    ) : filteredData.length === 0 ? (
                        <Combobox.Empty>
                            {emptyMessage}
                        </Combobox.Empty>
                    ) : (
                        options
                    )}
                </Combobox.Options>
            </Combobox.Dropdown>
        </Combobox>
    );
}
