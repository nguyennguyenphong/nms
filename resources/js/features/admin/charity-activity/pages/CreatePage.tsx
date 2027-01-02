import { lazy } from 'react';

import type {
    CharityActivityTagOption,
    CharityActivityUrls,
    SelectOption,
} from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface CharityActivityCreateProps {
    funds: SelectOption[];
    activityTypes: SelectOption[];
    activityStatuses: SelectOption[];
    availableTags?: CharityActivityTagOption[];
    urls: CharityActivityUrls & { store: string };
}

const CharityActivityForm = lazy(
    () =>
        import(
            '@/features/admin/charity-activity/components/CharityActivityForm/CharityActivityForm'
        ),
);

export default function CreatePage({
    funds,
    activityTypes,
    activityStatuses,
    availableTags,
    urls,
}: CharityActivityCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.charityActivitiesCreate')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.charityActivityCreateTitle')}
                    description={t('pageHeader.charityActivityCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.charityActivity'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createCharityActivity',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <CharityActivityForm
                        funds={funds}
                        activityTypes={activityTypes}
                        activityStatuses={activityStatuses}
                        availableTags={availableTags}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
