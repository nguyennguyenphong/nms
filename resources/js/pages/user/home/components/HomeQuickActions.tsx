import {
    ClientBadge,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';

interface QuickPortalAction {
    title: string;
    subtitle: string;
    route: ClientRouteKey;
    icon: 'heart' | 'calendarEvent' | 'users' | 'book';
    badge: string;
}

const QUICK_ACTIONS: QuickPortalAction[] = [
    {
        title: 'Đăng ký Quy y Tam Bảo',
        subtitle: 'Thọ Tam Quy Ngũ Giới, cấp Pháp danh & Điệp Quy y',
        route: 'refuge-registration',
        icon: 'heart',
        badge: 'Đang mở',
    },
    {
        title: 'Đăng ký Khóa tu',
        subtitle: 'Một Ngày An Lạc, Thiền tập nội trú & Đại lễ',
        route: 'ritual-retreat',
        icon: 'calendarEvent',
        badge: 'Lịch tu học',
    },
    {
        title: 'Hạnh nguyện Phụng sự',
        subtitle: 'Tham gia Ban Hộ tự, Trai soạn, Truyền thông',
        route: 'volunteer-registration',
        icon: 'users',
        badge: 'Tuyển TNV',
    },
    {
        title: 'Nghe Pháp âm & Kinh sách',
        subtitle: 'Kho tàng pháp thoại audio, video & kinh tụng PDF',
        route: 'dharma-voice',
        icon: 'book',
        badge: 'Miễn phí',
    },
];

export default function HomeQuickActions({
    onNavigate,
}: {
    onNavigate: (route: ClientRouteKey) => void;
}) {
    return (
        <section className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {QUICK_ACTIONS.map((item) => (
                <button
                    key={item.route}
                    type="button"
                    onClick={() => onNavigate(item.route)}
                    className="block h-full w-full text-left"
                >
                    <ClientCard className="group h-full transition-all duration-200 hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md">
                        <div className="mb-3 flex items-center justify-between">
                            <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-800 transition-colors group-hover:bg-amber-700 group-hover:text-white">
                                <Icon name={item.icon} size={20} />
                            </div>
                            <ClientBadge tone="amber" variant="light">
                                {item.badge}
                            </ClientBadge>
                        </div>
                        <h3 className="text-base font-bold text-stone-900">
                            {item.title}
                        </h3>
                        <p className="mt-1 text-xs leading-relaxed text-stone-600">
                            {item.subtitle}
                        </p>
                    </ClientCard>
                </button>
            ))}
        </section>
    );
}
