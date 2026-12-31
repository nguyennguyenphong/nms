import {
    ClientBadge,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_OPEN_REFUGE_PERIOD,
    MOCK_OPEN_VOLUNTEER_TEAMS,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';
import type { IconName } from '@/shared/ui/icons/types';

interface QuickPortalAction {
    id: string;
    title: string;
    subtitle: string;
    route?: ClientRouteKey;
    onClickAction?: 'prayer';
    icon: IconName;
    badge: string;
}

export default function HomeQuickActions({
    onNavigate,
    onOpenPrayer,
}: {
    onNavigate: (route: ClientRouteKey) => void;
    onOpenPrayer: () => void;
}) {
    const isRefugeOpen = Boolean(MOCK_OPEN_REFUGE_PERIOD?.is_open);
    const isVolunteerOpen = MOCK_OPEN_VOLUNTEER_TEAMS.length > 0;

    const actions: QuickPortalAction[] = [
        isRefugeOpen
            ? {
                  id: 'refuge',
                  title: 'Đăng ký Quy y Tam Bảo',
                  subtitle: 'Thọ Tam Quy Ngũ Giới, cấp Pháp danh & Điệp Quy y',
                  route: 'refuge-registration',
                  icon: 'heart',
                  badge: 'Đang mở',
              }
            : {
                  id: 'intro',
                  title: 'Tìm hiểu Tự viện',
                  subtitle: 'Lịch sử khai sơn, Chư Tăng Ni & Thanh quy',
                  route: 'introduction',
                  icon: 'building',
                  badge: 'Tự viện',
              },
        {
            id: 'retreats',
            title: 'Lịch Nghi lễ & Khóa tu',
            subtitle: 'Một Ngày An Lạc, Thiền tập nội trú & Đại lễ',
            route: 'ritual-retreat',
            icon: 'calendarEvent',
            badge: 'Thời khóa',
        },
        isVolunteerOpen
            ? {
                  id: 'volunteer',
                  title: 'Hạnh nguyện Phụng sự',
                  subtitle: 'Tham gia Ban Hộ tự, Trai soạn, Truyền thông',
                  route: 'volunteer-registration',
                  icon: 'users',
                  badge: 'Đang tuyển',
              }
            : {
                  id: 'dharma',
                  title: 'Nghe Pháp âm & Kinh sách',
                  subtitle: 'Kho tàng pháp thoại audio, video & kinh PDF',
                  route: 'dharma-voice',
                  icon: 'book',
                  badge: 'Tu học',
              },
        {
            id: 'prayer',
            title: 'Gửi Sớ Cầu An / Cầu Siêu',
            subtitle:
                'Gửi tâm nguyện cầu an gia đạo & hồi hướng chư hương linh',
            onClickAction: 'prayer',
            icon: 'flower',
            badge: 'Trực tuyến',
        },
    ];

    return (
        <section
            aria-label="Tác vụ nhanh Phật sự"
            className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
        >
            {actions.map((item) => (
                <button
                    key={item.id}
                    type="button"
                    onClick={() => {
                        if (item.onClickAction === 'prayer') {
                            onOpenPrayer();
                        } else if (item.route) {
                            onNavigate(item.route);
                        }
                    }}
                    className="block h-full w-full text-left"
                >
                    <ClientCard className="group h-full transition-all duration-200 hover:-translate-y-0.5 hover:border-[#7c2d12]/40 hover:shadow-md">
                        <div className="mb-3 flex items-center justify-between">
                            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-[#7c2d12]/10 text-[#7c2d12] transition-colors group-hover:bg-[#7c2d12] group-hover:text-white">
                                <Icon name={item.icon} size={20} />
                            </div>
                            <ClientBadge tone="amber" variant="light">
                                {item.badge}
                            </ClientBadge>
                        </div>
                        <h2 className="text-base font-bold text-stone-900">
                            {item.title}
                        </h2>
                        <p className="mt-1 text-xs leading-relaxed text-stone-600">
                            {item.subtitle}
                        </p>
                    </ClientCard>
                </button>
            ))}
        </section>
    );
}
