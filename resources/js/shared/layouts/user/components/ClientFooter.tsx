import { notifications } from '@mantine/notifications';
import { useState, type SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientButton,
    ClientDivider,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import { CLIENT_ROUTES } from '@/features/user/context/ClientNavigationContext';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';

export default function ClientFooter({
    getHref,
    onNavigate,
}: {
    getHref: (route: ClientRouteKey) => string;
    onNavigate: (route: ClientRouteKey, event?: SyntheticEvent) => void;
}) {
    const [newsletterEmail, setNewsletterEmail] = useState('');

    const handleSubscribe = (event: SyntheticEvent) => {
        event.preventDefault();
        if (!newsletterEmail.trim()) {
            notifications.show({
                title: 'Thông báo',
                message: 'Vui lòng nhập địa chỉ email để nhận bản tin Phật sự.',
                color: 'orange',
            });
            return;
        }
        notifications.show({
            title: 'Đăng ký Bản tin Thành công',
            message: `Quý Phật tử sẽ nhận thông báo lịch khóa tu và pháp âm mới nhất qua ${newsletterEmail}.`,
            color: 'teal',
        });
        setNewsletterEmail('');
    };

    return (
        <footer className="border-t border-stone-200 bg-stone-900 text-stone-300">
            <ClientContainer className="py-10 sm:py-12">
                <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-12">
                    <div className="lg:col-span-4">
                        <div className="flex items-center gap-3">
                            <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-500/15 text-amber-400">
                                <ClientLotusEmblem className="h-7 w-7" />
                            </div>
                            <div>
                                <div className="text-base font-bold text-white">
                                    {MOCK_TEMPLE_INFO.name}
                                </div>
                                <div className="text-xs text-amber-300/90">
                                    {MOCK_TEMPLE_INFO.sect}
                                </div>
                            </div>
                        </div>
                        <p className="mt-4 text-sm leading-relaxed text-stone-400">
                            “{MOCK_TEMPLE_INFO.slogan}”
                        </p>
                        <div className="mt-4 space-y-1.5 text-xs text-stone-400">
                            <div>
                                <strong className="text-stone-200">Địa chỉ:</strong>{' '}
                                {MOCK_TEMPLE_INFO.address}
                            </div>
                            <div>
                                <strong className="text-stone-200">Giờ mở cửa:</strong>{' '}
                                {MOCK_TEMPLE_INFO.open_hours} –{' '}
                                {MOCK_TEMPLE_INFO.close_hours} hằng ngày
                            </div>
                            <div>
                                <strong className="text-stone-200">Văn phòng:</strong>{' '}
                                {MOCK_TEMPLE_INFO.phone} · {MOCK_TEMPLE_INFO.email}
                            </div>
                        </div>
                    </div>

                    <div className="lg:col-span-2">
                        <h3 className="text-sm font-semibold text-white">
                            Tự viện & Tu học
                        </h3>
                        <ul className="mt-3 space-y-2 text-sm">
                            {(
                                [
                                    'introduction',
                                    'monastic',
                                    'dharma-voice',
                                    'ritual-retreat',
                                    'news',
                                ] as ClientRouteKey[]
                            ).map((r) => (
                                <li key={r}>
                                    <a
                                        href={getHref(r)}
                                        onClick={(e) => onNavigate(r, e)}
                                        className="text-stone-400 transition hover:text-amber-300"
                                    >
                                        {CLIENT_ROUTES[r].title}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div className="lg:col-span-2">
                        <h3 className="text-sm font-semibold text-white">
                            Phụng sự & Cộng đồng
                        </h3>
                        <ul className="mt-3 space-y-2 text-sm">
                            {(
                                [
                                    'refuge-registration',
                                    'volunteer-registration',
                                    'donation',
                                    'gallery',
                                    'faq',
                                ] as ClientRouteKey[]
                            ).map((r) => (
                                <li key={r}>
                                    <a
                                        href={getHref(r)}
                                        onClick={(e) => onNavigate(r, e)}
                                        className="text-stone-400 transition hover:text-amber-300"
                                    >
                                        {CLIENT_ROUTES[r].title}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div className="lg:col-span-4">
                        <h3 className="text-sm font-semibold text-white">
                            Đăng ký Nhận Bản tin Phật sự
                        </h3>
                        <p className="mt-2 text-xs leading-relaxed text-stone-400">
                            Nhận thông báo lịch khóa tu, ngày lễ lớn và các bài
                            pháp thoại mới qua email.
                        </p>
                        <form
                            onSubmit={handleSubscribe}
                            className="mt-3 flex flex-col gap-2 sm:flex-row"
                        >
                            <input
                                type="email"
                                value={newsletterEmail}
                                onChange={(e) =>
                                    setNewsletterEmail(e.currentTarget.value)
                                }
                                placeholder="Nhập email của quý vị..."
                                aria-label="Email nhận bản tin Phật sự"
                                className="flex-1 rounded-xl border border-stone-700 bg-stone-800 px-3.5 py-2 text-sm text-white placeholder-stone-400 focus:border-amber-500 focus:outline-none"
                            />
                            <ClientButton type="submit" variant="primary" size="sm">
                                Đăng ký
                            </ClientButton>
                        </form>
                        <div className="mt-4 flex flex-wrap gap-3 text-xs text-stone-400">
                            <button
                                type="button"
                                onClick={() => onNavigate('privacy')}
                                className="hover:text-amber-300"
                            >
                                Chính sách bảo mật
                            </button>
                            <span>·</span>
                            <button
                                type="button"
                                onClick={() => onNavigate('terms')}
                                className="hover:text-amber-300"
                            >
                                Điều khoản sử dụng
                            </button>
                        </div>
                    </div>
                </div>

                <ClientDivider className="my-8 border-stone-800" />

                <div className="flex flex-col items-center justify-between gap-3 text-xs text-stone-500 sm:flex-row">
                    <div>
                        © {new Date().getFullYear()} {MOCK_TEMPLE_INFO.name}.
                        Phụng sự Tam Bảo & Cộng đồng Phật tử.
                    </div>
                    <div>
                        Cổng thông tin Phật tử · Tương thích đa thiết bị & trình
                        duyệt
                    </div>
                </div>
            </ClientContainer>
        </footer>
    );
}
