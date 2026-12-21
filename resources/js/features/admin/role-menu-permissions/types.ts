import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
    description?: string;
    disabled?: boolean;
}

export interface RoleMenuPermissionItem extends BaseResourceRecord {
    role_id: string;
    role_name: string | null;
    role_url: string | null;
    menu_id: string;
    menu_title: string | null;
    menu_url: string | null;
    guard_name: string | null;
    can_view: boolean;
    is_active: boolean;
    is_protected_menu?: boolean;
    created_by_name: string | null;
    updated_by_name: string | null;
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
    protectedMenuIds?: string[];
    urls: {
        index: string;
        store: string;
    };
}

export interface RoleMenuPermissionShowProps {
    item: RoleMenuPermissionItem;
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
    protectedMenuIds?: string[];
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
