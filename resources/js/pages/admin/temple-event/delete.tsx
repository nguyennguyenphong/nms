import { useForm } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    TempleEvent,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

interface TempleEventDeleteProps {
    item: TempleEvent;
    urls: TempleEventUrls & { delete: string };
}

export default function TempleEventDelete({
    item,
    urls,
}: TempleEventDeleteProps) {
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeEvent() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title="Xóa sự kiện">
            <Stack gap="md">
                <PageHeader
                    title="Xóa sự kiện"
                    description="Xác nhận xóa sự kiện khỏi hệ thống."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Sự kiện', href: urls.index },
                        { label: 'Xóa dữ liệu' },
                    ]}
                />

                <SectionCard>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={item.title}
                    >
                        Bạn có chắc chắn muốn xóa sự kiện này? Dữ liệu sẽ được đưa vào thùng rác (soft delete).
                    </FeedbackAlert>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: 'Hủy bỏ' }}
                    save={false}
                    delete={{
                        show: true,
                        label: 'Xác nhận xóa',
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                title="Xác nhận xóa sự kiện"
                message="Bạn có chắc chắn muốn xóa sự kiện này? Hành động này có thể ảnh hưởng đến dữ liệu hiển thị."
                confirmLabel="Xác nhận xóa"
                cancelLabel="Hủy bỏ"
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeEvent}
            />
        </AdminLayout>
    );
}
