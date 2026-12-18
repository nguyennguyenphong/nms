import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface RoleMenuPermissionItem extends BaseResourceRecord {
    can_view: boolean;
    is_active: boolean;
    menu_id: string | number | boolean | null;
    menu_title: string | number | boolean | null;
    role_id: string | number | boolean | null;
    role_name: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface RoleMenuPermissionIndexProps {
    items: ResourcePaginatedData<RoleMenuPermissionItem>;
    filters: BaseResourceFilters;
    stats: {
        total: number;
        active: number;
        inactive: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface RoleMenuPermissionCreateProps {
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface RoleMenuPermissionShowProps {
    item: RoleMenuPermissionItem;
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        deleteConfirmation?: string | null;
    };
}

export interface RoleMenuPermissionDeleteProps {
    item: RoleMenuPermissionItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
