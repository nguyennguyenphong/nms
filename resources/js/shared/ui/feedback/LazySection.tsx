import { Skeleton, type SkeletonProps } from '@mantine/core';
import { type ReactNode, Suspense, memo } from 'react';

interface LazySectionProps {
    children: ReactNode;
    height?: SkeletonProps['height'];
    radius?: SkeletonProps['radius'];
}

function LazySectionComponent({
    children,
    height = 320,
    radius = 'md',
}: LazySectionProps) {
    return (
        <Suspense fallback={<Skeleton height={height} radius={radius} />}>
            {children}
        </Suspense>
    );
}

export const LazySection = memo(LazySectionComponent);
export default LazySection;
