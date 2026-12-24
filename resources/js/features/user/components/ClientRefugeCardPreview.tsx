import { ClientLotusEmblem } from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import type { ClientBuddhistProfile } from '@/features/user/types';
import { AppBadge, AppButton, AppGroup, AppPaper } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

export interface ClientRefugeCardPreviewProps {
    profile: ClientBuddhistProfile;
    onPrint?: () => void;
}

export default function ClientRefugeCardPreview({
    profile,
    onPrint,
}: ClientRefugeCardPreviewProps) {
    return (
        <AppPaper
            radius="lg"
            withBorder
            className="relative overflow-hidden border-amber-300 bg-gradient-to-br from-[#fffdf7] via-[#fef7e6] to-[#f9ebd0] p-6 shadow-sm"
        >
            <div className="pointer-events-none absolute -top-10 -right-10 opacity-10">
                <ClientLotusEmblem className="h-44 w-44 text-amber-800" />
            </div>

            <div className="relative flex flex-col gap-5">
                <AppGroup justify="space-between" align="flex-start" wrap="wrap">
                    <div className="flex items-center gap-3">
                        <div className="flex h-12 w-12 items-center justify-center rounded-full border border-amber-400 bg-white text-amber-800">
                            <ClientLotusEmblem className="h-7 w-7" />
                        </div>
                        <div>
                            <AppText
                                size="xs"
                                fw={700}
                                className="tracking-widest text-amber-800 uppercase"
                            >
                                {MOCK_TEMPLE_INFO.name}
                            </AppText>
                            <AppTitle order={3} className="text-lg font-bold text-stone-900">
                                Điệp Chứng Nhận Quy Y Tam Bảo
                            </AppTitle>
                        </div>
                    </div>
                    <AppBadge color="teal" variant="light" size="md">
                        Đã thọ Tam Quy Ngũ Giới
                    </AppBadge>
                </AppGroup>

                <div className="grid grid-cols-1 gap-4 rounded-xl border border-amber-200/80 bg-white/80 p-4 sm:grid-cols-2">
                    <div>
                        <AppText size="xs" c="dimmed">
                            Pháp danh
                        </AppText>
                        <AppText size="lg" fw={700} className="text-amber-900">
                            {profile.dharma_name || 'Chưa cập nhật'}
                        </AppText>
                    </div>
                    <div>
                        <AppText size="xs" c="dimmed">
                            Số Chứng nhận Quy y
                        </AppText>
                        <AppText size="md" fw={600}>
                            {profile.refuge_certificate_number}
                        </AppText>
                    </div>
                    <div>
                        <AppText size="xs" c="dimmed">
                            Thế danh (Họ và tên)
                        </AppText>
                        <AppText size="sm" fw={600}>
                            {profile.full_name}
                        </AppText>
                    </div>
                    <div>
                        <AppText size="xs" c="dimmed">
                            Ngày sinh
                        </AppText>
                        <AppText size="sm" fw={600}>
                            {profile.date_of_birth}
                        </AppText>
                    </div>
                    <div>
                        <AppText size="xs" c="dimmed">
                            Ngày Quy y
                        </AppText>
                        <AppText size="sm" fw={600}>
                            {profile.refuge_date}
                        </AppText>
                    </div>
                    <div>
                        <AppText size="xs" c="dimmed">
                            Bổn sư Truyền giới
                        </AppText>
                        <AppText size="sm" fw={600}>
                            {profile.refuge_master}
                        </AppText>
                    </div>
                </div>

                <AppGroup justify="space-between" align="center" wrap="wrap">
                    <AppText size="xs" c="dimmed">
                        Địa chỉ: {MOCK_TEMPLE_INFO.address}
                    </AppText>
                    {onPrint && (
                        <AppButton
                            variant="outline"
                            color="amber"
                            size="xs"
                            leftSection={<Icon name="download" size={14} />}
                            onClick={onPrint}
                        >
                            In / Tải Thẻ Quy y
                        </AppButton>
                    )}
                </AppGroup>
            </div>
        </AppPaper>
    );
}
