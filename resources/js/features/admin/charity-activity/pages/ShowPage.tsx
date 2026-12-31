import { lazy } from 'react';

import type {
    CharityActivity,
    CharityActivityTagOption,
    CharityActivityUrls,
    SelectOption,
} from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface CharityActivityShowProps {
    item: CharityActivity;
    funds: SelectOption[];
    activityTypes: SelectOption[];
    activityStatuses: SelectOption[];
    availableTags?: CharityActivityTagOption[];
    urls: CharityActivityUrls & { update: string; deleteConfirmation: string };
}

const CharityActivityForm = lazy(
    () =>
        import(
            '@/features/admin/charity-activity/components/CharityActivityForm/CharityActivityForm'
        ),
);

export default function ShowPage({
    item,
    funds,
    activityTypes,
    activityStatuses,
    availableTags,
    urls,
}: CharityActivityShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showCharityActivityTitle', {
                name: item.title,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.charityActivityTitle', {
                        name: item.title,
                    })}
                    description={t('pageHeader.charityActivityDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.charityActivity'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />

                <LazySection height={360}>
                    <CharityActivityForm
                        item={item}
                        funds={funds}
                        activityTypes={activityTypes}
                        activityStatuses={activityStatuses}
                        availableTags={availableTags}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
