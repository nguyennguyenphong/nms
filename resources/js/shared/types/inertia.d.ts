import type { AdminSharedProps } from '@/shared/types/admin';

declare module '@inertiajs/core' {
    interface PageProps extends AdminSharedProps {}
}
