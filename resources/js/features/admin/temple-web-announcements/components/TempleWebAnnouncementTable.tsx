import {
    ANNOUNCEMENT_ACCESSOR_TO_QUERY,
    ANNOUNCEMENT_QUERY_TO_ACCESSOR,
} from '@/features/admin/temple-web-announcements/constants';
import {
    useTempleWebAnnouncementAdditionalColumns,
    useTempleWebAnnouncementColumns,
} from '@/features/admin/temple-web-announcements/hooks';
import type {
    SelectOption,
    TempleWebAnnouncementFilters,
    TempleWebAnnouncementItem,
} from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, AppStack, SelectField } from '@/shared/ui';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

interface TempleWebAnnouncementTableProps {
    items: ResourcePaginatedData<TempleWebAnnouncementItem>;
    filters: TempleWebAnnouncementFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    statusOptions: SelectOption[];
    audienceTypeOptions: SelectOption[];
    announcementTypeOptions: SelectOption[];
    onFilterChange: (
        key: 'status' | 'audienceType' | 'announcementType',
        value: string,
    ) => void;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, sortDir: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (perPage: number) => void;
    onPageChange: (page: number) => void;
}

export default function TempleWebAnnouncementTable({
    items,
    filters,
    search,
    fetching,
    hasActiveFilters,
    statusOptions,
    audienceTypeOptions,
    announcementTypeOptions,
    onFilterChange,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: TempleWebAnnouncementTableProps) {
    const { t } = useTranslation();
    const columns = useTempleWebAnnouncementColumns();
    const additionalColumns = useTempleWebAnnouncementAdditionalColumns();

    return (
        <AppStack gap="md">
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        clearable
                        placeholder={t('templeWebAnnouncements.filterStatus')}
                        data={statusOptions}
                        value={filters.status || null}
                        onChange={(value) =>
                            onFilterChange('status', value ?? '')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        clearable
                        placeholder={t(
                            'templeWebAnnouncements.filterAudience',
                        )}
                        data={audienceTypeOptions}
                        value={filters.audienceType || null}
                        onChange={(value) =>
                            onFilterChange('audienceType', value ?? '')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        clearable
                        placeholder={t('templeWebAnnouncements.filterType')}
                        data={announcementTypeOptions}
                        value={filters.announcementType || null}
                        onChange={(value) =>
                            onFilterChange('announcementType', value ?? '')
                        }
                    />
                </AppGrid.Col>
            </AppGrid>

            <AdminResourceTable<TempleWebAnnouncementItem>
                storeColumnsKey="admin-temple-web-announcements-table"
                items={items}
                filters={filters}
                search={search}
                fetching={fetching}
                hasActiveFilters={hasActiveFilters}
                columns={columns}
                extraAdditionalColumns={additionalColumns}
                queryToAccessor={ANNOUNCEMENT_QUERY_TO_ACCESSOR}
                accessorToQuery={ANNOUNCEMENT_ACCESSOR_TO_QUERY}
                searchLabel={t('templeWebAnnouncements.searchLabel')}
                searchPlaceholder={t(
                    'templeWebAnnouncements.searchPlaceholder',
                )}
                emptyTitle={t('templeWebAnnouncements.emptyTitle')}
                emptyDescription={t('templeWebAnnouncements.emptyDescription')}
                onSearchChange={onSearchChange}
                onSearchSubmit={onSearchSubmit}
                onResetFilters={onResetFilters}
                onSortChange={onSortChange}
                onRecordsPerPageChange={onRecordsPerPageChange}
                onPageChange={onPageChange}
            />
        </AppStack>
    );
}
