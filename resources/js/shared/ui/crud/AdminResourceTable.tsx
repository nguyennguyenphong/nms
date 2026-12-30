import { router } from '@inertiajs/react';
import type { DataTableSortStatus } from 'mantine-datatable';
import { memo, useCallback, useMemo, type ReactNode } from 'react';

import { useAdminPermissions } from '@/shared/hooks/useAdminPermissions';
import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import DataTable, {
    type DataTableColumn,
} from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppGroup from '@/shared/ui/layout/AppGroup';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import { useSystemFormat } from '@/shared/utils/systemFormat';

export interface ResourcePaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from?: number | null;
    to?: number | null;
}

export interface BaseResourceRecord {
    id: number | string;
    created_at?: string | null;
    updated_at?: string | null;
    urls?: {
        show?: string | null;
        deleteConfirmation?: string | null;
    };
}

interface AdminResourceTableProps<T extends BaseResourceRecord> {
    storeColumnsKey: string;
    items: ResourcePaginatedData<T>;
    filters: BaseResourceFilters;
    columns: DataTableColumn<T>[];
    extraAdditionalColumns?: DataTableColumn<T>[];
    extraFilters?: ReactNode;
    queryToAccessor: Record<string, string>;
    accessorToQuery: Record<string, string>;
    defaultSortBy?: string;
    defaultSortDir?: 'asc' | 'desc';
    minWidth?: number;
    emptyTitle: string;
    emptyDescription: string;
    hideDefaultActions?: boolean;
    hideIndexColumn?: boolean;
    showCreatedAtColumn?: boolean;
    showUpdatedAtColumn?: boolean;
    defaultToggleCreatedAt?: boolean;
    defaultToggleUpdatedAt?: boolean;
    recordsPerPageLabel?: string;
    countLabel?: string;
    onEdit?: (record: T) => void;
    onDelete?: (record: T) => void;
    extraRowActions?: (record: T) => ReactNode;
    searchLabel: string;
    searchPlaceholder: string;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, direction: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (value: number) => void;
    onPageChange: (page: number) => void;
}

function AdminResourceTableComponent<T extends BaseResourceRecord>({
    storeColumnsKey,
    items,
    filters,
    columns,
    extraAdditionalColumns = [],
    extraFilters,
    queryToAccessor,
    accessorToQuery,
    defaultSortBy = 'updatedAt',
    defaultSortDir = 'desc',
    minWidth = 780,
    hideDefaultActions = false,
    hideIndexColumn = false,
    showCreatedAtColumn = true,
    showUpdatedAtColumn = true,
    defaultToggleCreatedAt = false,
    defaultToggleUpdatedAt = true,
    recordsPerPageLabel,
    countLabel,
    onEdit,
    onDelete,
    extraRowActions,
    emptyTitle,
    emptyDescription,
    searchLabel,
    searchPlaceholder,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: AdminResourceTableProps<T>) {
    const { t } = useTranslation();
    const { abilities, canRead, canUpdate, canDelete } = useAdminPermissions();
    const allowShowAction = abilities.resource === null || canRead || canUpdate;
    const allowDeleteAction = abilities.resource === null || canDelete;
    const { numberFormat } = useSystemFormat();
    const perPage = filters.perPage ?? items.per_page ?? 10;
    const page = filters.page ?? items.current_page ?? 1;

    const indexedColumns = useMemo<DataTableColumn<T>[]>(() => {
        if (hideIndexColumn) {
            return columns;
        }
        const alreadyHasIndex = columns.some(
            (col) => String(col.accessor) === 'index' || String(col.accessor) === 'row_number',
        );
        if (alreadyHasIndex) {
            return columns;
        }
        return [
            {
                accessor: 'index',
                title: t('table.index'),
                width: 64,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            ...columns,
        ];
    }, [columns, hideIndexColumn, page, perPage, t]);

    const additionalColumns = useMemo<DataTableColumn<T>[]>(() => {
        const hasExtraActions = extraAdditionalColumns.some(
            (col) => String(col.accessor) === 'actions',
        );
        const hasExtraCreatedAt = extraAdditionalColumns.some(
            (col) => String(col.accessor) === 'created_at',
        );
        const hasExtraUpdatedAt = extraAdditionalColumns.some(
            (col) => String(col.accessor) === 'updated_at',
        );

        const timestampCols: DataTableColumn<T>[] = [];
        if (showCreatedAtColumn && !hasExtraCreatedAt) {
            timestampCols.push({
                accessor: 'created_at',
                title: t('table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: defaultToggleCreatedAt,
                width: 170,
                render: (record) => record.created_at || '—',
            });
        }
        if (showUpdatedAtColumn && !hasExtraUpdatedAt) {
            timestampCols.push({
                accessor: 'updated_at',
                title: t('table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: defaultToggleUpdatedAt,
                width: 170,
                render: (record) => record.updated_at || '—',
            });
        }

        const shouldRenderDefaultActions =
            !hideDefaultActions &&
            !hasExtraActions &&
            (allowShowAction || allowDeleteAction || Boolean(extraRowActions));

        return [
            ...extraAdditionalColumns,
            ...timestampCols,
            ...(!shouldRenderDefaultActions
                ? []
                : [
                      {
                          accessor: 'actions',
                          title: t('table.actions'),
                          width: 116,
                          textAlign: 'center' as const,
                          toggleable: false,
                          render: (record: T) => {
                              const showUrl = record.urls?.show;
                              const deleteUrl = record.urls?.deleteConfirmation;
                              const canShowRow =
                                  allowShowAction &&
                                  (Boolean(showUrl) || Boolean(onEdit));
                              const canDeleteRow =
                                  allowDeleteAction &&
                                  (Boolean(deleteUrl) || Boolean(onDelete));

                              return (
                                  <AppGroup
                                      gap="xs"
                                      justify="center"
                                      wrap="nowrap"
                                  >
                                      {extraRowActions?.(record)}
                                      {canShowRow ? (
                                          <AppTooltip label={t('actions.view')}>
                                              <AppActionIcon
                                                  variant="light"
                                                  color="blue"
                                                  aria-label={t('actions.view')}
                                                  onClick={() => {
                                                      if (showUrl) {
                                                          router.visit(showUrl);
                                                      } else {
                                                          onEdit?.(record);
                                                      }
                                                  }}
                                              >
                                                  <Icon name="eye" size={16} />
                                              </AppActionIcon>
                                          </AppTooltip>
                                      ) : null}
                                      {canDeleteRow ? (
                                          <AppTooltip
                                              label={t('actions.delete')}
                                          >
                                              <AppActionIcon
                                                  variant="light"
                                                  color="red"
                                                  aria-label={t(
                                                      'actions.delete',
                                                  )}
                                                  onClick={() => {
                                                      if (deleteUrl) {
                                                          router.visit(
                                                              deleteUrl,
                                                          );
                                                      } else {
                                                          onDelete?.(record);
                                                      }
                                                  }}
                                              >
                                                  <Icon
                                                      name="trash"
                                                      size={16}
                                                  />
                                              </AppActionIcon>
                                          </AppTooltip>
                                      ) : null}
                                  </AppGroup>
                              );
                          },
                      },
                  ]),
        ];
    }, [
        allowDeleteAction,
        allowShowAction,
        defaultToggleCreatedAt,
        defaultToggleUpdatedAt,
        extraAdditionalColumns,
        extraRowActions,
        hideDefaultActions,
        onDelete,
        onEdit,
        showCreatedAtColumn,
        showUpdatedAtColumn,
        t,
    ]);

    const currentSortKey = filters.sortBy ?? defaultSortBy;
    const sortStatus: DataTableSortStatus<T> = {
        columnAccessor:
            queryToAccessor[currentSortKey] ?? currentSortKey ?? 'updated_at',
        direction: filters.sortDir ?? defaultSortDir,
    };

    const handleSortStatusChange = useCallback(
        (nextStatus: DataTableSortStatus<T>) => {
            const rawKey = String(
                nextStatus.sortKey ?? nextStatus.columnAccessor,
            );
            const mapped = accessorToQuery[rawKey] ?? rawKey ?? defaultSortBy;
            onSortChange(mapped, nextStatus.direction);
        },
        [accessorToQuery, defaultSortBy, onSortChange],
    );

    const paginationText = useCallback(
        ({
            from,
            to,
            totalRecords,
        }: {
            from: number;
            to: number;
            totalRecords: number;
        }) => {
            const range = `${numberFormat.format(from)}–${numberFormat.format(to)} / ${numberFormat.format(totalRecords)}`;
            return countLabel ? `${range} ${countLabel}` : range;
        },
        [countLabel, numberFormat],
    );

    return (
        <DataTable<T>
            storeColumnsKey={storeColumnsKey}
            records={items.data}
            columns={indexedColumns}
            idAccessor="id"
            minWidth={minWidth}
            fetching={fetching}
            emptyTitle={emptyTitle}
            emptyDescription={emptyDescription}
            search={{
                value: search,
                label: searchLabel,
                placeholder: searchPlaceholder,
                buttonLabel: t('actions.search'),
                onChange: onSearchChange,
                onSearch: onSearchSubmit,
            }}
            extraFilters={extraFilters}
            hasActiveFilters={hasActiveFilters}
            clearFiltersLabel={t('actions.resetFilters')}
            onClearFilters={onResetFilters}
            columnVisibility={{
                label: t('actions.columnVisibility'),
                resetLabel: t('actions.resetColumns'),
                columns: additionalColumns,
            }}
            sortStatus={sortStatus}
            onSortStatusChange={handleSortStatusChange}
            pagination={{
                page: items.current_page,
                onPageChange,
                totalRecords: items.total,
                recordsPerPage: items.per_page,
                onRecordsPerPageChange,
                recordsPerPageOptions: [10, 25, 50, 100],
                recordsPerPageLabel,
                paginationText,
            }}
        />
    );
}

const AdminResourceTable = memo(
    AdminResourceTableComponent,
) as typeof AdminResourceTableComponent;

export default AdminResourceTable;
