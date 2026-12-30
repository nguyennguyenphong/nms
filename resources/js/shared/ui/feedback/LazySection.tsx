import { Skeleton, type SkeletonProps } from '@mantine/core';
import {
    type ReactNode,
    Suspense,
    memo,
    useSyncExternalStore,
} from 'react';

import AppErrorBoundary from '@/shared/ui/feedback/AppErrorBoundary';

interface LazySectionProps {
    children: ReactNode;
    height?: SkeletonProps['height'];
    radius?: SkeletonProps['radius'];
}

const emptySubscribe = () => () => {};
const getClientSnapshot = () => true;
const getServerSnapshot = () => false;

function LazySectionComponent({
    children,
    height = 320,
    radius = 'md',
}: LazySectionProps) {
    const isClient = useSyncExternalStore(
        emptySubscribe,
        getClientSnapshot,
        getServerSnapshot,
    );

    if (!isClient) {
        return <Skeleton height={height} radius={radius} animate />;
    }

    return (
        <AppErrorBoundary>
            <Suspense fallback={<Skeleton height={height} radius={radius} animate />}>
                {children}
            </Suspense>
        </AppErrorBoundary>
    );
}

export const LazySection = memo(LazySectionComponent);
export default LazySection;
