import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleScriptureCategory } from '@/features/admin/temple-scripture-category/hooks';
import type {
    PaginatedData,
    ScriptureCategory,
    ScriptureCategoryFilters,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AdminCreateButton, AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCategoryIndexProps {
    categories: PaginatedData<ScriptureCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: ScriptureCategoryFilters;
    urls: ScriptureCategoryUrls & { create: string };
}

const TempleScriptureCategoryStats = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture-category/components/TempleScriptureCategoryStats'
        ),
);

const TempleScriptureCategoryTable = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture-category/components/TempleScriptureCategoryTable'
        ),
);

export default function IndexPage({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: TempleScriptureCategoryIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useTempleScriptureCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.scripturesCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeScriptureCategoryTitle')}
                    description={t(
                        'pageHeader.templeScriptureCategoryDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeScriptureCategories',
                            ),
                        },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleScriptureCategoryStats
                        locale={locale}
                        totalCategories={totalCategories}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <TempleScriptureCategoryTable
                            categories={categories}
                            filters={filters}
                            search={index.search}
                            fetching={index.fetching}
                            hasActiveFilters={index.hasActiveFilters}
                            onSearchChange={index.setSearch}
                            onSearch={index.searchCategories}
                            onClearFilters={index.resetFilters}
                            onSortChange={index.changeSort}
                            onPageChange={index.changePage}
                            onRecordsPerPageChange={index.changeRecordsPerPage}
                            onEdit={index.navigateToDetail}
                            onDelete={index.navigateToDelete}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
