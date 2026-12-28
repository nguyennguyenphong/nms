import {
    createContext,
    useCallback,
    useContext,
    useEffect,
    useMemo,
    useState,
    type ReactNode,
} from 'react';

import type {
    ClientNavigationParams,
    ClientRouteKey,
    ClientRouteMeta,
} from '@/features/user/types';

export const CLIENT_ROUTES: Record<ClientRouteKey, ClientRouteMeta> = {
    home: {
        key: 'home',
        path: '/',
        title: 'Trang chủ',
        group: 'main',
    },
    introduction: {
        key: 'introduction',
        path: '/gioi-thieu',
        title: 'Giới thiệu Tự viện',
        group: 'main',
    },
    news: {
        key: 'news',
        path: '/tin-tuc',
        title: 'Tin tức & Phật sự',
        group: 'main',
    },
    'news-detail': {
        key: 'news-detail',
        path: '/tin-tuc/chi-tiet',
        title: 'Chi tiết Phật sự',
        group: 'main',
    },
    'dharma-voice': {
        key: 'dharma-voice',
        path: '/phap-am',
        title: 'Pháp âm & Kinh tạng',
        group: 'practice',
    },
    'ritual-retreat': {
        key: 'ritual-retreat',
        path: '/nghi-le-khoa-tu',
        title: 'Nghi lễ & Khóa tu',
        group: 'practice',
    },
    monastic: {
        key: 'monastic',
        path: '/tang-ni',
        title: 'Chư Tăng Ni',
        group: 'main',
    },
    gallery: {
        key: 'gallery',
        path: '/thu-vien-anh',
        title: 'Thư viện Hình ảnh',
        group: 'community',
    },
    donation: {
        key: 'donation',
        path: '/cung-duong-tu-thien',
        title: 'Cúng dường & Từ thiện',
        group: 'community',
    },
    faq: {
        key: 'faq',
        path: '/hoi-dap',
        title: 'Hỏi đáp Phật pháp',
        group: 'community',
    },
    search: {
        key: 'search',
        path: '/tim-kiem',
        title: 'Tìm kiếm',
        group: 'community',
    },
    'refuge-registration': {
        key: 'refuge-registration',
        path: '/dang-ky-quy-y',
        title: 'Đăng ký Quy y Tam Bảo',
        group: 'practice',
    },
    'volunteer-registration': {
        key: 'volunteer-registration',
        path: '/dang-ky-tinh-nguyen',
        title: 'Đăng ký Phụng sự',
        group: 'practice',
    },
    account: {
        key: 'account',
        path: '/tai-khoan-ca-nhan',
        title: 'Tài khoản Phật tử',
        group: 'account',
    },
    login: {
        key: 'login',
        path: '/dang-nhap',
        title: 'Đăng nhập',
        group: 'auth',
    },
    register: {
        key: 'register',
        path: '/dang-ky',
        title: 'Đăng ký Tài khoản',
        group: 'auth',
    },
    'forgot-password': {
        key: 'forgot-password',
        path: '/quen-mat-khau',
        title: 'Quên mật khẩu',
        group: 'auth',
    },
    'verify-otp': {
        key: 'verify-otp',
        path: '/xac-thuc-ma-otp',
        title: 'Xác thực OTP',
        group: 'auth',
    },
    'reset-password': {
        key: 'reset-password',
        path: '/dat-lai-mat-khau',
        title: 'Đặt lại mật khẩu',
        group: 'auth',
    },
    privacy: {
        key: 'privacy',
        path: '/chinh-sach-bao-mat',
        title: 'Chính sách Bảo mật',
        group: 'legal',
    },
    terms: {
        key: 'terms',
        path: '/dieu-khoan-su-dung',
        title: 'Điều khoản Sử dụng',
        group: 'legal',
    },
    'error-404': {
        key: 'error-404',
        path: '/404',
        title: 'Lỗi 404 - Không tìm thấy',
        group: 'legal',
    },
    'error-403': {
        key: 'error-403',
        path: '/403',
        title: 'Lỗi 403 - Không có quyền',
        group: 'legal',
    },
    'error-500': {
        key: 'error-500',
        path: '/500',
        title: 'Lỗi 500 - Máy chủ',
        group: 'legal',
    },
};

interface ClientNavigationContextValue {
    activeRoute: ClientRouteKey;
    params: ClientNavigationParams;
    isPreviewShell: boolean;
    isAuthenticated: boolean;
    setIsAuthenticated: (value: boolean) => void;
    navigate: (route: ClientRouteKey, params?: ClientNavigationParams) => void;
    getHref: (route: ClientRouteKey, params?: ClientNavigationParams) => string;
}

const ClientNavigationContext =
    createContext<ClientNavigationContextValue | null>(null);

function parseHashRoute(
    fallbackRoute: ClientRouteKey,
): { route: ClientRouteKey; params: ClientNavigationParams } {
    if (typeof window === 'undefined') {
        return { route: fallbackRoute, params: {} };
    }

    const rawHash = window.location.hash.replace(/^#\/?/, '');
    if (!rawHash) {
        return { route: fallbackRoute, params: {} };
    }

    const [routePart, queryPart] = rawHash.split('?');
    const key = routePart as ClientRouteKey;
    const validKey = key && key in CLIENT_ROUTES ? key : fallbackRoute;
    const searchParams = new URLSearchParams(queryPart ?? '');
    const params: ClientNavigationParams = {
        slug: searchParams.get('slug') ?? undefined,
        tab: searchParams.get('tab') ?? undefined,
        q: searchParams.get('q') ?? undefined,
        category: searchParams.get('category') ?? undefined,
    };

    return { route: validKey, params };
}

function buildHashUrl(
    route: ClientRouteKey,
    params?: ClientNavigationParams,
): string {
    const search = new URLSearchParams();
    if (params?.slug) search.set('slug', params.slug);
    if (params?.tab) search.set('tab', params.tab);
    if (params?.q) search.set('q', params.q);
    if (params?.category) search.set('category', params.category);

    const query = search.toString();
    return `#/${route}${query ? `?${query}` : ''}`;
}

export function ClientNavigationProvider({
    initialRoute = 'home',
    initialParams = {},
    isPreviewShell = true,
    children,
}: {
    initialRoute?: ClientRouteKey;
    initialParams?: ClientNavigationParams;
    isPreviewShell?: boolean;
    children: ReactNode;
}) {
    const [activeRoute, setActiveRoute] = useState<ClientRouteKey>(
        () => parseHashRoute(initialRoute).route,
    );
    const [params, setParams] = useState<ClientNavigationParams>(() => ({
        ...initialParams,
        ...parseHashRoute(initialRoute).params,
    }));
    const [isAuthenticated, setIsAuthenticated] = useState<boolean>(true);

    useEffect(() => {
        if (typeof window === 'undefined') {
            return;
        }

        const handleHashChange = () => {
            const parsed = parseHashRoute(initialRoute);
            setActiveRoute(parsed.route);
            setParams(parsed.params);
        };

        window.addEventListener('hashchange', handleHashChange);
        return () => window.removeEventListener('hashchange', handleHashChange);
    }, [initialRoute]);

    const navigate = useCallback(
        (route: ClientRouteKey, nextParams: ClientNavigationParams = {}) => {
            setActiveRoute(route);
            setParams(nextParams);

            if (typeof window !== 'undefined') {
                window.location.hash = buildHashUrl(route, nextParams);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        [],
    );

    const getHref = useCallback(
        (route: ClientRouteKey, nextParams?: ClientNavigationParams) => {
            if (isPreviewShell) {
                return buildHashUrl(route, nextParams);
            }
            return CLIENT_ROUTES[route].path;
        },
        [isPreviewShell],
    );

    const value = useMemo<ClientNavigationContextValue>(
        () => ({
            activeRoute,
            params,
            isPreviewShell,
            isAuthenticated,
            setIsAuthenticated,
            navigate,
            getHref,
        }),
        [activeRoute, params, isPreviewShell, isAuthenticated, navigate, getHref],
    );

    return (
        <ClientNavigationContext.Provider value={value}>
            {children}
        </ClientNavigationContext.Provider>
    );
}

export function useClientNavigation() {
    const ctx = useContext(ClientNavigationContext);
    if (!ctx) {
        return {
            activeRoute: 'home' as ClientRouteKey,
            params: {} as ClientNavigationParams,
            isPreviewShell: false,
            isAuthenticated: true,
            setIsAuthenticated: () => {},
            navigate: (route: ClientRouteKey) => {
                if (typeof window !== 'undefined') {
                    window.location.href = CLIENT_ROUTES[route].path;
                }
            },
            getHref: (route: ClientRouteKey) => CLIENT_ROUTES[route].path,
        };
    }
    return ctx;
}
