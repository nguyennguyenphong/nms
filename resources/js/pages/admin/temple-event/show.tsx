import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import type {
    EventStatusOption,
    EventTypeOption,
    TempleEvent,
    TempleEventCategoryOption,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import TempleEventForm from '@/features/admin/temple-event/components/TempleEventForm/TempleEventForm';

interface TempleEventShowProps {
    item: TempleEvent;
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    urls: TempleEventUrls & { update: string; deleteConfirmation: string };
}

export default function TempleEventShow({
    item,
    categories,
    eventTypes,
    eventStatuses,
    urls,
}: TempleEventShowProps) {
    return (
        <AdminLayout title="Chỉnh sửa sự kiện">
            <Stack gap="md">
                <PageHeader
                    title="Chỉnh sửa sự kiện"
                    description="Hiển thị đầy đủ thông tin chi tiết của một sự kiện, bao gồm tên sự kiện, danh mục, nội dung mô tả, thời gian tổ chức, địa điểm, hình ảnh và trạng thái hiển thị. Hỗ trợ người quản trị kiểm tra, theo dõi và nắm bắt toàn bộ thông tin sự kiện, phục vụ công tác quản lý và kiểm soát nội dung trên hệ thống."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Sự kiện', href: urls.index },
                        { label: item.title },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.deleteConfirmation ?? urls.index)}
                            leftSection={<Icon name="trash" size={17} />}
                            variant="filled"
                            color="red"
                        >
                            Xóa dữ liệu
                        </AppButton>
                    }
                />
                <TempleEventForm
                    item={item}
                    categories={categories}
                    eventTypes={eventTypes}
                    eventStatuses={eventStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
