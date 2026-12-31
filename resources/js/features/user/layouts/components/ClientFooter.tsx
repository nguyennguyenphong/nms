import { notifications } from '@mantine/notifications';
import type { SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientButton,
    ClientDivider,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import { CLIENT_ROUTES } from '@/features/user/context/ClientNavigationContext';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import { newsletterSchema } from '@/features/user/schemas/registrationSchemas';
import type { ClientRouteKey } from '@/features/user/types';
import { sanitizeUrl } from '@/shared/security/safeUrl';

export default function ClientFooter({
    getHref,
    onNavigate,
}: {
    getHref: (route: ClientRouteKey) => string;
    onNavigate: (route: ClientRouteKey, event?: SyntheticEvent) => void;
}) {
    const newsletterForm = useClientValidatedForm({
        initialValues: { email: '' },
        schema: newsletterSchema,
    });

    const handleSubscribe = newsletterForm.handleSubmit((data) => {
        notifications.show({
            title: 'Đăng ký Bản tin Thành công',
            message: `Quý Phật tử sẽ nhận thông báo lịch khóa tu và pháp âm mới nhất qua ${data.email}.`,
            color: 'teal',
        });
        newsletterForm.reset();
    });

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
                                <strong className="text-stone-200">
                                    Địa chỉ:
                                </strong>{' '}
                                {MOCK_TEMPLE_INFO.address}
                            </div>
                            <div>
                                <strong className="text-stone-200">
                                    Giờ mở cửa:
                                </strong>{' '}
                                {MOCK_TEMPLE_INFO.open_hours} –{' '}
                                {MOCK_TEMPLE_INFO.close_hours} hằng ngày
                            </div>
                            <div>
                                <strong className="text-stone-200">
                                    Văn phòng:
                                </strong>{' '}
                                {MOCK_TEMPLE_INFO.phone} ·{' '}
                                {MOCK_TEMPLE_INFO.email}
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
                                        href={sanitizeUrl(getHref(r))}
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
                                    'gallery',
                                    'faq',
                                    'search',
                                ] as ClientRouteKey[]
                            ).map((r) => (
                                <li key={r}>
                                    <a
                                        href={sanitizeUrl(getHref(r))}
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
                            noValidate
                            className="mt-3"
                        >
                            <div className="flex flex-col gap-2 sm:flex-row">
                                <input
                                    type="email"
                                    value={newsletterForm.values.email}
                                    onChange={(e) =>
                                        newsletterForm.setField(
                                            'email',
                                            e.currentTarget.value,
                                        )
                                    }
                                    placeholder="Nhập email của quý vị..."
                                    aria-label="Email nhận bản tin Phật sự"
                                    aria-invalid={Boolean(
                                        newsletterForm.errors.email,
                                    )}
                                    aria-describedby={
                                        newsletterForm.errors.email
                                            ? 'footer-newsletter-error'
                                            : undefined
                                    }
                                    className="flex-1 rounded-xl border border-stone-700 bg-stone-800 px-3.5 py-2 text-sm text-white placeholder-stone-400 focus:border-amber-500 focus:outline-none"
                                />
                                <ClientButton
                                    type="submit"
                                    variant="primary"
                                    size="sm"
                                    loading={newsletterForm.isSubmitting}
                                >
                                    Đăng ký
                                </ClientButton>
                            </div>
                            {newsletterForm.errors.email && (
                                <p
                                    id="footer-newsletter-error"
                                    role="alert"
                                    className="mt-1.5 text-xs text-red-400"
                                >
                                    {newsletterForm.errors.email}
                                </p>
                            )}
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
