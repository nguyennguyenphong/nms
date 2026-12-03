import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import EventForm from '@/features/admin/temple-event/components/EventForm';
import type {
    TempleEventCategoryOption,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleEventCreateProps {
    categories: TempleEventCategoryOption[];
    urls: TempleEventUrls & { store: string };
}

export default function TempleEventCreate({
    categories,
    urls,
}: TempleEventCreateProps) {
    return (
        <AdminLayout title="Thêm sự kiện">
            <Stack gap="md">
                <PageHeader
                    title="Thêm sự kiện"
                    description="Tạo mới sự kiện chùa."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Sự kiện', href: urls.index },
                        { label: 'Thêm mới' },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.index)}
                            leftSection={<Icon name="arrowLeft" size={17} />}
                        >
                            Quay lại danh sách
                        </AppButton>
                    }
                />
                <EventForm
                    categories={categories}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
