import { Head } from '@inertiajs/react';

import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import { AppPaper, AppStack } from '@/shared/ui';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export function TermsView() {
    return (
        <>
            <Head title="Điều khoản Sử dụng" />
            <ClientContainer size="md">
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Quy ước Sinh hoạt Trực tuyến"
                        title="Điều khoản Sử dụng Cổng Thông tin"
                        description={`Quy chuẩn ứng xử văn minh, chánh ngữ trên không gian mạng của ${MOCK_TEMPLE_INFO.name}.`}
                    />
                    <AppPaper p="xl" radius="md" withBorder className="bg-white">
                        <AppStack gap="md">
                            <div>
                                <AppTitle order={4}>1. Tinh thần Chánh ngữ & Hòa hợp</AppTitle>
                                <AppText size="sm" c="dimmed" mt={4}>
                                    Khi tham gia bình luận hoặc gửi câu hỏi Phật pháp, quý Phật tử vui lòng sử dụng ngôn từ hòa ái, tôn trọng Tam Bảo và không đăng tải nội dung quảng cáo, chia rẽ.
                                </AppText>
                            </div>
                            <div>
                                <AppTitle order={4}>2. Bản quyền Kinh sách & Pháp âm</AppTitle>
                                <AppText size="sm" c="dimmed" mt={4}>
                                    Các tài liệu kinh sách và pháp âm trên cổng thông tin được chia sẻ miễn phí cho mục đích tu học. Vui lòng không sử dụng vào mục đích thương mại.
                                </AppText>
                            </div>
                            <div>
                                <AppTitle order={4}>3. Trách nhiệm đăng ký Khóa tu & Phụng sự</AppTitle>
                                <AppText size="sm" c="dimmed" mt={4}>
                                    Khi đã đăng ký tham dự khóa tu hoặc ban tình nguyện, nếu có việc đột xuất không thể tham gia, xin vui lòng thông báo sớm để Ban Tổ chức nhường suất cho đạo hữu khác.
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

export default function TermsPage() {
    return (
        <ClientPortalShell initialRoute="terms">
            <TermsView />
        </ClientPortalShell>
    );
}
