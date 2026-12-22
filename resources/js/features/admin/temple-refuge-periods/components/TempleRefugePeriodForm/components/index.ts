import { lazy } from 'react';

export const PeriodInformationSection = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/components/PeriodInformationSection'
        ),
);

export const PeriodScheduleSection = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/components/PeriodScheduleSection'
        ),
);

export const PeriodStatusSection = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/components/PeriodStatusSection'
        ),
);
