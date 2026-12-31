import { notifications } from '@mantine/notifications';

import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import { prayerRequestSchema } from '@/features/user/schemas/registrationSchemas';
import {
    AppModal,
    FeedbackAlert,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';

export default function HomePrayerModal({
    opened,
    onClose,
}: {
    opened: boolean;
    onClose: () => void;
}) {
    const form = useClientValidatedForm({
        initialValues: {
            prayer_type: 'cau_an',
            requester_name: '',
            phone: '',
            target_names: '',
            wish_content: '',
        },
        schema: prayerRequestSchema,
    });

    const handleSubmit = form.handleSubmit(() => {
        notifications.show({
            title: 'Đã Tiếp Nhận Sớ Nguyện Cầu',
            message:
                'Văn phòng Tự viện đã ghi nhận sớ để chư Tăng tụng niệm hồi hướng trong thời khóa gần nhất.',
            color: 'teal',
        });
        form.reset();
        onClose();
    });

    return (
        <AppModal
            opened={opened}
            onClose={onClose}
            title="Gửi Sớ Cầu An / Cầu Siêu Trực Tuyến"
            size="lg"
        >
            <form onSubmit={handleSubmit} noValidate className="space-y-4">
                <SelectField
                    label="Loại Sớ nguyện cầu"
                    required
                    value={form.values.prayer_type}
                    error={form.errors.prayer_type}
                    aria-invalid={Boolean(form.errors.prayer_type)}
                    onChange={(v) =>
                        form.setField('prayer_type', v ?? 'cau_an')
                    }
                    data={[
                        {
                            value: 'cau_an',
                            label: 'Sớ Cầu An (Bình an gia đạo, sức khỏe)',
                        },
                        {
                            value: 'cau_sieu',
                            label: 'Sớ Cầu Siêu / Bài vị Cửu huyền thất tổ',
                        },
                        {
                            value: 'ky_an',
                            label: 'Kỳ an Khóa lễ Dược Sư / Rằm hằng tháng',
                        },
                    ]}
                />

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <TextField
                        label="Họ tên tín chủ phát tâm (hoặc Pháp danh)"
                        placeholder="Ví dụ: Nguyễn Văn An (Thiện Đức)"
                        required
                        value={form.values.requester_name}
                        error={form.errors.requester_name}
                        aria-invalid={Boolean(form.errors.requester_name)}
                        onChange={(e) =>
                            form.setField(
                                'requester_name',
                                e.currentTarget.value,
                            )
                        }
                    />
                    <TextField
                        label="Số điện thoại liên hệ"
                        placeholder="0905 xxx xxx"
                        value={form.values.phone}
                        error={form.errors.phone}
                        aria-invalid={Boolean(form.errors.phone)}
                        onChange={(e) =>
                            form.setField('phone', e.currentTarget.value)
                        }
                    />
                </div>

                <TextareaField
                    label={
                        form.values.prayer_type === 'cau_sieu'
                            ? 'Họ tên chư Hương linh / Cửu huyền thất tổ'
                            : 'Danh sách thành viên cầu an (Họ tên, năm sinh)'
                    }
                    placeholder="Nhập danh sách từng người..."
                    required
                    minRows={3}
                    value={form.values.target_names}
                    error={form.errors.target_names}
                    aria-invalid={Boolean(form.errors.target_names)}
                    onChange={(e) =>
                        form.setField('target_names', e.currentTarget.value)
                    }
                />

                <TextareaField
                    label="Lời nguyện cầu / Ghi chú thêm"
                    placeholder="Nguyện cầu quốc thái dân an, gia đình hòa thuận, thân tâm thường an lạc..."
                    minRows={2}
                    value={form.values.wish_content}
                    error={form.errors.wish_content}
                    aria-invalid={Boolean(form.errors.wish_content)}
                    onChange={(e) =>
                        form.setField('wish_content', e.currentTarget.value)
                    }
                />

                <FeedbackAlert color="amber" variant="light">
                    Tự viện tiếp nhận sớ cầu nguyện miễn phí với tâm thành kính,
                    không thu bất kỳ khoản lệ phí bắt buộc nào.
                </FeedbackAlert>

                <div className="flex justify-end gap-2">
                    <ClientButton
                        variant="outline"
                        onClick={onClose}
                        disabled={form.isSubmitting}
                    >
                        Đóng
                    </ClientButton>
                    <ClientButton
                        type="submit"
                        variant="primary"
                        loading={form.isSubmitting}
                    >
                        Gửi Sớ Nguyện Cầu
                    </ClientButton>
                </div>
            </form>
        </AppModal>
    );
}
