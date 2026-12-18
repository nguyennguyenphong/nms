import { Link } from '@inertiajs/react';
import { ActionIcon, Badge, Group } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';

import type { TempleHeroItem } from '../types';

const HERO_MODE_LABELS: Record<string, string> = {
    image_text: 'Hình nền & Chữ',
    color_text: 'Nền màu & Chữ',
    marquee_text: 'Marquee Chữ',
    marquee_image: 'Marquee Ảnh',
    marquee_mixed: 'Marquee Ảnh & Chữ',
    carousel: 'Carousel Slide',
};

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    title: 'title',
    heroMode: 'hero_mode',
    hero_mode: 'hero_mode',
    displayOrder: 'display_order',
    display_order: 'display_order',
    is_active: 'is_active',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    title: 'title',
    hero_mode: 'heroMode',
    display_order: 'displayOrder',
    is_active: 'isActive',
};

interface TempleHeroTableProps {
    items: ResourcePaginatedData<TempleHeroItem>;
    filters: BaseResourceFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, sortDir: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (perPage: number) => void;
    onPageChange: (page: number) => void;
}

export default function TempleHeroTable({
    items,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: TempleHeroTableProps) {
    const columns: DataTableColumn<TempleHeroItem>[] = [
        {
            accessor: 'title',
            title: 'Tiêu đề',
            sortable: true,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.title ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'hero_mode',
            title: 'Kiểu hiển thị',
            sortable: true,
            render: (record) => (
                <Badge variant="light" color="indigo">
                    {HERO_MODE_LABELS[record.hero_mode] ?? record.hero_mode}
                </Badge>
            ),
        },
        {
            accessor: 'source_type',
            title: 'Nguồn dữ liệu',
            render: (record) => (
                <Badge variant="light">{String(record.source_type ?? 'manual')}</Badge>
            ),
        },
        {
            accessor: 'display_order',
            title: 'Thứ tự',
            sortable: true,
            render: (record) => String(record.display_order ?? 0),
        },
        {
            accessor: 'is_active',
            title: 'Trạng thái',
            sortable: true,
            render: (record) => (
                <Badge color={record.is_active ? 'green' : 'gray'} variant="light">
                    {record.is_active ? 'Hoạt động' : 'Tạm ẩn'}
                </Badge>
            ),
        },
        {
            accessor: 'updated_at',
            title: 'Cập nhật lúc',
            sortable: true,
            render: (record) => String(record.updated_at ?? '-'),
        },
        {
            accessor: 'actions',
            title: 'Thao tác',
            textAlign: 'center',
            width: 110,
            render: (record) => (
                <Group gap={6} justify="center" wrap="nowrap">
                    <ActionIcon
                        variant="subtle"
                        color="blue"
                        component={Link}
                        href={record.urls.show}
                        aria-label="Xem chi tiết"
                    >
                        <Icon name="eye" size={16} />
                    </ActionIcon>
                    {record.urls.deleteConfirmation && (
                        <ActionIcon
                            variant="subtle"
                            color="red"
                            component={Link}
                            href={record.urls.deleteConfirmation}
                            aria-label="Xóa"
                        >
                            <Icon name="trash" size={16} />
                        </ActionIcon>
                    )}
                </Group>
            ),
        },
    ];

    return (
        <AdminResourceTable<TempleHeroItem>
            storeColumnsKey="temple-heroes-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy Hero banner nào."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo tiêu đề, mô tả hoặc mã định danh..."
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
