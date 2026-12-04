import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import type {
    EventStatusOption,
    EventTypeOption,
    TempleEventCategoryOption,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import TempleEventForm from '@/features/admin/temple-event/components/TempleEventForm/TempleEventForm';

interface TempleEventCreateProps {
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    urls: TempleEventUrls & { store: string };
}

export default function TempleEventCreate({
    categories,
    eventTypes,
    eventStatuses,
    urls,
}: TempleEventCreateProps) {
    return (
        <AdminLayout title="Thêm sự kiện">
            <Stack gap="md">
                <PageHeader
                    title="Thêm sự kiện"
                    description="Tạo mới sự kiện và thiết lập đầy đủ các thông tin cần thiết, bao gồm tên sự kiện, danh mục, nội dung mô tả, thời gian tổ chức, địa điểm, hình ảnh và các thông tin liên quan khác. Hỗ trợ chuẩn hóa dữ liệu ngay từ bước khởi tạo, đảm bảo thông tin sự kiện được lưu trữ đầy đủ, chính xác và sẵn sàng cho các hoạt động quản lý, cập nhật và hiển thị trên website."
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
                <TempleEventForm
                    categories={categories}
                    eventTypes={eventTypes}
                    eventStatuses={eventStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
