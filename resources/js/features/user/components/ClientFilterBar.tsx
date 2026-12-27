import type { ReactNode } from 'react';

import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import {
    AppPaper,
    SearchField,
    SelectField,
} from '@/shared/ui';

export interface FilterOption {
    value: string;
    label: string;
}

export interface ClientFilterBarProps {
    search: string;
    onSearchChange: (value: string) => void;
    searchPlaceholder?: string;
    category?: string | null;
    onCategoryChange?: (value: string | null) => void;
    categoryOptions?: FilterOption[];
    categoryPlaceholder?: string;
    extraSlot?: ReactNode;
    onReset?: () => void;
    hasActiveFilters?: boolean;
}

export default function ClientFilterBar({
    search,
    onSearchChange,
    searchPlaceholder = 'Tìm kiếm theo tiêu đề, nội dung...',
    category,
    onCategoryChange,
    categoryOptions,
    categoryPlaceholder = 'Tất cả chuyên mục',
    extraSlot,
    onReset,
    hasActiveFilters = false,
}: ClientFilterBarProps) {
    return (
        <AppPaper
            p="md"
            radius="md"
            withBorder
            className="border-stone-200/90 bg-white"
        >
            <div className="flex flex-col gap-3 md:flex-row md:items-center">
                <div className="flex-1">
                    <SearchField
                        key={search === '' ? 'empty' : 'active'}
                        initialValue={search}
                        onSearch={onSearchChange}
                        placeholder={searchPlaceholder}
                    />
                </div>

                {categoryOptions && onCategoryChange && (
                    <div className="w-full md:w-60">
                        <SelectField
                            value={category ?? null}
                            onChange={onCategoryChange}
                            data={categoryOptions}
                            placeholder={categoryPlaceholder}
                            clearable
                        />
                    </div>
                )}

                {extraSlot}

                {hasActiveFilters && onReset && (
                    <ClientButton
                        variant="ghost"
                        size="sm"
                        onClick={onReset}
                    >
                        Đặt lại bộ lọc
                    </ClientButton>
                )}
            </div>
        </AppPaper>
    );
}
