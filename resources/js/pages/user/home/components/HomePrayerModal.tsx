import { notifications } from '@mantine/notifications';
import { useState, type SyntheticEvent } from 'react';

import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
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
    const [prayerType, setPrayerType] = useState<string>('cau_an');
    const [requesterName, setRequesterName] = useState('');
    const [phone, setPhone] = useState('');
    const [targetNames, setTargetNames] = useState('');
    const [wishContent, setWishContent] = useState('');

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (!requesterName.trim() || !targetNames.trim()) {
            notifications.show({
                title: 'Thiếu thông tin',
                message:
                    'Vui lòng nhập họ tên người phát tâm và danh sách tên hồi hướng.',
                color: 'orange',
            });
            return;
        }
        notifications.show({
            title: 'Đã Tiếp Nhận Sớ Nguyện Cầu',
            message:
                'Văn phòng Tự viện đã ghi nhận sớ để chư Tăng tụng niệm hồi hướng trong thời khóa gần nhất.',
            color: 'teal',
        });
        setRequesterName('');
        setPhone('');
        setTargetNames('');
        setWishContent('');
        onClose();
    };

    return (
        <AppModal
            opened={opened}
            onClose={onClose}
            title="Gửi Sớ Cầu An / Cầu Siêu Trực Tuyến"
            size="lg"
        >
            <form onSubmit={handleSubmit} className="space-y-4">
                <SelectField
                    label="Loại Sớ nguyện cầu"
                    required
                    value={prayerType}
                    onChange={(v) => setPrayerType(v ?? 'cau_an')}
                    data={[
                        { value: 'cau_an', label: 'Sớ Cầu An (Bình an gia đạo, sức khỏe)' },
                        { value: 'cau_sieu', label: 'Sớ Cầu Siêu / Bài vị Cửu huyền thất tổ' },
                        { value: 'ky_an', label: 'Kỳ an Khóa lễ Dược Sư / Rằm hằng tháng' },
                    ]}
                />

                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <TextField
                        label="Họ tên tín chủ phát tâm (hoặc Pháp danh)"
                        placeholder="Ví dụ: Nguyễn Văn An (Thiện Đức)"
                        required
                        value={requesterName}
                        onChange={(e) =>
                            setRequesterName(e.currentTarget.value)
                        }
                    />
                    <TextField
                        label="Số điện thoại liên hệ"
                        placeholder="0905 xxx xxx"
                        value={phone}
                        onChange={(e) => setPhone(e.currentTarget.value)}
                    />
                </div>

                <TextareaField
                    label={
                        prayerType === 'cau_sieu'
                            ? 'Họ tên chư Hương linh / Cửu huyền thất tổ'
                            : 'Danh sách thành viên cầu an (Họ tên, năm sinh)'
                    }
                    placeholder="Nhập danh sách từng người..."
                    required
                    minRows={3}
                    value={targetNames}
                    onChange={(e) => setTargetNames(e.currentTarget.value)}
                />

                <TextareaField
                    label="Lời nguyện cầu / Ghi chú thêm"
                    placeholder="Nguyện cầu quốc thái dân an, gia đình hòa thuận, thân tâm thường an lạc..."
                    minRows={2}
                    value={wishContent}
                    onChange={(e) => setWishContent(e.currentTarget.value)}
                />

                <FeedbackAlert color="amber" variant="light">
                    Tự viện tiếp nhận sớ cầu nguyện miễn phí với tâm thành kính,
                    không thu bất kỳ khoản lệ phí bắt buộc nào.
                </FeedbackAlert>

                <div className="flex justify-end gap-2">
                    <ClientButton variant="outline" onClick={onClose}>
                        Đóng
                    </ClientButton>
                    <ClientButton type="submit" variant="primary">
                        Gửi Sớ Nguyện Cầu
                    </ClientButton>
                </div>
            </form>
        </AppModal>
    );
}
