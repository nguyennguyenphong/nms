import { Head } from '@inertiajs/react';

import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import { AppPaper, AppStack } from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function PrivacyView() {
    return (
        <>
            <Head title="Chính sách Bảo mật" />
            <ClientContainer size="md">
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Quy định Bảo vệ Dữ liệu"
                        title="Chính sách Bảo mật Thông tin Phật tử"
                        description={`Áp dụng cho Cổng thông tin điện tử ${MOCK_TEMPLE_INFO.name}.`}
                    />
                    <AppPaper p="xl" radius="md" withBorder className="bg-white">
                        <AppStack gap="md">
                            <div>
                                <AppTitle order={4}>1. Mục đích thu thập thông tin</AppTitle>
                                <AppText size="sm" c="dimmed" mt={4}>
                                    Thông tin cá nhân (họ tên, pháp danh, ngày sinh, số điện thoại, email, địa chỉ) chỉ được sử dụng cho công tác cấp Điệp Quy y Tam Bảo, sắp xếp khóa tu, phân công ban phụng sự và ghi nhận công đức minh bạch.
                                </AppText>
                            </div>
                            <div>
                                <AppTitle order={4}>2. Bảo mật & Không chia sẻ thương mại</AppTitle>
                                <AppText size="sm" c="dimmed" mt={4}>
                                    Tự viện cam kết bảo mật tuyệt đối dữ liệu Phật tử, không mua bán hay chia sẻ cho bất kỳ bên thứ ba nào ngoài mục đích Phật sự nội bộ.
                                </AppText>
                            </div>
                            <div>
                                <AppTitle order={4}>3. Quyền tra cứu và cập nhật</AppTitle>
                                <AppText size="sm" c="dimmed" mt={4}>
                                    Quý Phật tử có thể chủ động cập nhật hồ sơ tại mục Tài khoản Phật tử hoặc liên hệ Văn phòng Tự viện qua email {MOCK_TEMPLE_INFO.email}.
                                </AppText>
                            </div>
                        </AppStack>
                    </AppPaper>
                </AppStack>
            </ClientContainer>
        </>
    );
}

import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function PrivacyPage() {
    return (
        <ClientPortalShell initialRoute="privacy">
            <PrivacyView />
        </ClientPortalShell>
    );
}
