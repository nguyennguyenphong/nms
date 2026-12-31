import { lazy } from 'react';

import type {
    BuddhistItem,
    BuddhistPdfAssets,
    BuddhistTempleInfo,
    BuddhistUrls,
    SelectOption,
} from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface BuddhistShowProps {
    item: BuddhistItem;
    templeInfo?: BuddhistTempleInfo | null;
    pdfAssets?: BuddhistPdfAssets;
    users: SelectOption[];
    genders: SelectOption[];
    urls: BuddhistUrls & { update: string };
}

const BuddhistForm = lazy(
    () => import('@/features/admin/buddhist/components/BuddhistForm/BuddhistForm'),
);

export default function ShowPage({
    item,
    templeInfo,
    pdfAssets,
    users,
    genders,
    urls,
}: BuddhistShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.buddhistDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.buddhistDetailTitle')}
                    description={t('pageHeader.buddhistDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.buddhists'),
                            href: urls.index,
                        },
                        { label: item.full_name },
                    ]}
                />

                <LazySection height={360}>
                    <BuddhistForm
                        item={item}
                        templeInfo={templeInfo}
                        pdfAssets={pdfAssets}
                        users={users}
                        genders={genders}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        exportRefugeCardUrl={urls.exportRefugeCard}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        searchUsersUrl={urls.searchUsers}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
