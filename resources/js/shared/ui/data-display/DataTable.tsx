import {
    ScrollArea,
    Skeleton,
    Table,
} from '@mantine/core';
import type { ReactNode } from 'react';

import EmptyState from '@/shared/ui/feedback/EmptyState';

export interface DataTableColumn<Row> {
    key: string;
    label: ReactNode;
    render: (row: Row) => ReactNode;
    align?: 'left' | 'center' | 'right';
}

interface DataTableProps<Row> {
    columns: DataTableColumn<Row>[];
    rows: Row[];
    getRowKey: (row: Row) => string | number;
    emptyTitle: string;
    emptyDescription?: string;
    isLoading?: boolean;
    minWidth?: number;
}

export default function DataTable<Row>({
    columns,
    rows,
    getRowKey,
    emptyTitle,
    emptyDescription,
    isLoading = false,
    minWidth = 640,
}: DataTableProps<Row>) {
    if (isLoading) {
        return (
            <div className="space-y-4 p-4" aria-label="Đang tải dữ liệu">
                {Array.from({ length: 4 }, (_, index) => (
                    <Skeleton key={index} height={36} radius="sm" />
                ))}
            </div>
        );
    }

    if (rows.length === 0) {
        return (
            <EmptyState
                title={emptyTitle}
                description={emptyDescription}
            />
        );
    }

    return (
        <ScrollArea>
            <Table miw={minWidth} verticalSpacing="sm" highlightOnHover>
                <Table.Thead>
                    <Table.Tr>
                        {columns.map((column) => (
                            <Table.Th key={column.key} ta={column.align ?? 'left'}>
                                {column.label}
                            </Table.Th>
                        ))}
                    </Table.Tr>
                </Table.Thead>
                <Table.Tbody>
                    {rows.map((row) => (
                        <Table.Tr key={getRowKey(row)}>
                            {columns.map((column) => (
                                <Table.Td key={column.key} ta={column.align ?? 'left'}>
                                    {column.render(row)}
                                </Table.Td>
                            ))}
                        </Table.Tr>
                    ))}
                </Table.Tbody>
            </Table>
        </ScrollArea>
    );
}
