import { notifications } from '@mantine/notifications';

import ClientRefugeCardPreview from '@/features/user/components/ClientRefugeCardPreview';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import type { ClientBuddhistProfile } from '@/features/user/types';

export default function AccountRefugeCardTab({
    profile,
}: {
    profile: ClientBuddhistProfile;
}) {
    return (
        <div>
            <ClientSectionHeader
                title="Thẻ Chứng nhận Quy y Tam Bảo"
                description="Bản điện tử Điệp Quy y do Văn phòng Tự viện cấp."
            />
            <ClientRefugeCardPreview
                profile={profile}
                onPrint={() =>
                    notifications.show({
                        title: 'Đang xuất Điệp Quy y PDF',
                        message:
                            'Điệp chứng nhận Quy y Tam Bảo đang được tải xuống.',
                        color: 'teal',
                    })
                }
            />
        </div>
    );
}
