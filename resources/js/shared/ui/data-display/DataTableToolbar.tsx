import {
    Checkbox,
    Divider,
    Group,
    Popover,
    ScrollArea,
    Stack,
    Text,
} from '@mantine/core';
import {
    IconAdjustmentsHorizontal,
    IconFilterX,
    IconSearch,
} from '@tabler/icons-react';
import type { ReactNode, SyntheticEvent } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';

export interface DataTableSearch {
    value: string;
    label: string;
    placeholder: string;
    buttonLabel: string;
    onChange: (value: string) => void;
    onSearch: () => void;
}

export interface DataTableColumnVisibility {
    label: string;
    resetLabel: string;
    labels?: Record<string, ReactNode>;
}

interface ColumnToggle {
    accessor: string;
    toggleable: boolean;
    toggled: boolean;
}

interface DataTableToolbarProps {
    search?: DataTableSearch;
    extraFilters?: ReactNode;
    hasActiveFilters: boolean;
    clearFiltersLabel?: string;
    onClearFilters?: () => void;
    columnVisibility?: DataTableColumnVisibility;
    columnsToggle: ColumnToggle[];
    onToggleColumn: (accessor: string, toggled: boolean) => void;
    onResetColumns: () => void;
    fetching: boolean;
}

export default function DataTableToolbar({
    search,
    extraFilters,
    hasActiveFilters,
    clearFiltersLabel,
    onClearFilters,
    columnVisibility,
    columnsToggle,
    onToggleColumn,
    onResetColumns,
    fetching,
}: DataTableToolbarProps) {
    function submitSearch(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        search?.onSearch();
    }

    return (
        <Stack gap="sm">
            <div className="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                {search && (
                    <form
                        role="search"
                        onSubmit={submitSearch}
                        className="flex min-w-0 flex-1 flex-col gap-3 sm:flex-row sm:items-end"
                    >
                        <TextField
                            className="min-w-0 flex-1"
                            label={search.label}
                            autoFocus
                            type="search"
                            name="search"
                            autoComplete="off"
                            placeholder={search.placeholder}
                            value={search.value}
                            onChange={(event) =>
                                search.onChange(event.currentTarget.value)
                            }
                        />
                        <AppButton
                            type="submit"
                            loading={fetching}
                            className="w-full shrink-0 sm:w-auto"
                            leftSection={<IconSearch size={16} />}
                        >
                            {search.buttonLabel}
                        </AppButton>
                    </form>
                )}

                <Group
                    gap="xs"
                    justify="flex-end"
                    wrap="wrap"
                    className="w-full sm:w-auto"
                >
                    {hasActiveFilters &&
                        clearFiltersLabel &&
                        onClearFilters && (
                            <AppButton
                                type="button"
                                variant="default"
                                disabled={fetching}
                                leftSection={<IconFilterX size={16} />}
                                onClick={onClearFilters}
                            >
                                {clearFiltersLabel}
                            </AppButton>
                        )}
                    {columnVisibility && (
                        <Popover
                            position="bottom-end"
                            withArrow
                            shadow="md"
                            withinPortal
                            middlewares={{ flip: true, shift: { padding: 8 } }}
                        >
                            <Popover.Target>
                                <div>
                                    <AppButton
                                        type="button"
                                        variant="default"
                                        leftSection={
                                            <IconAdjustmentsHorizontal size={16} />
                                        }
                                    >
                                        {columnVisibility.label}
                                    </AppButton>
                                </div>
                            </Popover.Target>
                            <Popover.Dropdown
                                miw={240}
                                maw="calc(100vw - 24px)"
                                p="sm"
                            >
                                <Stack gap="xs">
                                    <Text size="sm" fw={600}>
                                        {columnVisibility.label}
                                    </Text>
                                    <Divider />
                                    <ScrollArea.Autosize
                                        mah={280}
                                        type="auto"
                                        offsetScrollbars
                                    >
                                        <Stack gap="xs" py={2}>
                                            {columnsToggle
                                                .filter(
                                                    (column) => column.toggleable,
                                                )
                                                .map((column) => (
                                                    <Checkbox
                                                        key={column.accessor}
                                                        label={
                                                            columnVisibility
                                                                .labels?.[
                                                                column.accessor
                                                            ] ?? column.accessor
                                                        }
                                                        checked={column.toggled}
                                                        onChange={(event) =>
                                                            onToggleColumn(
                                                                column.accessor,
                                                                event.currentTarget
                                                                    .checked,
                                                            )
                                                        }
                                                    />
                                                ))}
                                        </Stack>
                                    </ScrollArea.Autosize>
                                    <Divider />
                                    <AppButton
                                        type="button"
                                        variant="light"
                                        size="xs"
                                        onClick={onResetColumns}
                                        leftSection={
                                            <Icon name="refresh" size={16} />
                                        }
                                    >
                                        {columnVisibility.resetLabel}
                                    </AppButton>
                                </Stack>
                            </Popover.Dropdown>
                        </Popover>
                    )}
                </Group>
            </div>

            {extraFilters ? <div>{extraFilters}</div> : null}
        </Stack>
    );
}
