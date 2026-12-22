import { lazy } from 'react';

export const RefugeApplicantSection = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/components/RefugeApplicantSection'
        ),
);

export const RefugeCeremonySection = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/components/RefugeCeremonySection'
        ),
);

export const RefugeStatusSection = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/components/RefugeStatusSection'
        ),
);
