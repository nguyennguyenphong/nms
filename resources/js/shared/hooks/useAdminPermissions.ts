import { usePage } from '@inertiajs/react';
import { useCallback, useMemo } from 'react';

import type { AdminModuleAbilities } from '@/shared/types/admin';

const DEFAULT_ABILITIES: AdminModuleAbilities = {
    resource: null,
    routeAction: null,
    isListing: false,
    canCreate: false,
    canRead: false,
    canUpdate: false,
    canDelete: false,
};

export function useAdminPermissions() {
    const { admin } = usePage().props;
    const user = admin?.user ?? null;
    const isSuperadmin = Boolean(user?.is_superadmin);
    const abilities: AdminModuleAbilities = admin?.abilities ?? DEFAULT_ABILITIES;

    const permissionSet = useMemo(
        () => new Set<string>(user?.permissions ?? []),
        [user?.permissions],
    );

    const can = useCallback(
        (permission: string): boolean => {
            if (!user) {
                return false;
            }
            if (isSuperadmin) {
                return true;
            }

            return permissionSet.has(permission);
        },
        [isSuperadmin, permissionSet, user],
    );

    return {
        isSuperadmin,
        roles: user?.roles ?? [],
        permissions: user?.permissions ?? [],
        abilities,
        canCreate: isSuperadmin || abilities.canCreate,
        canRead: isSuperadmin || abilities.canRead,
        canUpdate: isSuperadmin || abilities.canUpdate,
        canDelete: isSuperadmin || abilities.canDelete,
        can,
    };
}
