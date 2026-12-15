import { Stack } from '@mantine/core';

import BuddhistForm from '@/features/admin/buddhist/components/BuddhistForm/BuddhistForm';
import type {
    BuddhistItem,
    BuddhistPdfAssets,
    BuddhistTempleInfo,
    BuddhistUrls,
    SelectOption,
} from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface BuddhistShowProps {
    item: BuddhistItem;
    templeInfo?: BuddhistTempleInfo | null;
    pdfAssets?: BuddhistPdfAssets;
    users: SelectOption[];
    genders: SelectOption[];
    urls: BuddhistUrls & { update: string };
}

export default function BuddhistShow({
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
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.buddhistDetailTitle')}
                    description={t('pageHeader.buddhistDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.buddhists'), href: urls.index },
                        { label: item.full_name },
                    ]}
                />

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
            </Stack>
        </AdminLayout>
    );
}
