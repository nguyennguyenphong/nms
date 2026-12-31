import {
    DEFAULT_SORT_BY,
    DEFAULT_SORT_DIR,
} from '@/features/admin/setting/constants';
import type { SettingFilters } from '@/features/admin/setting/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';

interface SettingExtraFilters {
    groupName: string | null;
    type: string | null;
}

interface UseSettingOptions {
    indexUrl: string;
    filters: SettingFilters;
}

const EXTRA_FILTER_DEFAULTS: SettingExtraFilters = {
    groupName: null,
    type: null,
};

export function useSetting({ indexUrl, filters }: UseSettingOptions) {
    return useResourceFilters<SettingExtraFilters>({
        indexUrl,
        filters,
        defaultSortBy: DEFAULT_SORT_BY,
        defaultSortDir: DEFAULT_SORT_DIR,
        extraFilterDefaults: EXTRA_FILTER_DEFAULTS,
        debounceMs: 300,
    });
}
