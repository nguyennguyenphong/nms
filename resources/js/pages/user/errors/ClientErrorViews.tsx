import {
    IconAlertTriangle,
    IconFileUnknown,
    IconShieldLock,
} from '@tabler/icons-react';

import ErrorPageLayout from '@/features/errors/components/ErrorPageLayout';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';

export function ClientNotFoundErrorView() {
    const { getHref, isAuthenticated } = useClientNavigation();

    return (
        <ErrorPageLayout
            status={404}
            color="blue"
            icon={<IconFileUnknown size={32} />}
            headTitle="404 · Không tìm thấy trang"
            title="Trang Phật sự không tồn tại"
            description="Đường dẫn quý Phật tử truy cập có thể đã thay đổi hoặc không còn khả dụng. Xin hoan hỷ quay về Trang chủ để tiếp tục tu học."
            homeUrl={getHref('home')}
            dashboardUrl={getHref('account')}
            loginUrl={getHref('login')}
            isAdmin={false}
            isAuthenticated={isAuthenticated}
        />
    );
}

export function ClientForbiddenErrorView() {
    const { getHref, isAuthenticated } = useClientNavigation();

    return (
        <ErrorPageLayout
            status={403}
            color="orange"
            icon={<IconShieldLock size={32} />}
            headTitle="403 · Không có quyền truy cập"
            title="Khu vực dành riêng cho Phật tử đã xác thực"
            description="Quý Phật tử cần đăng nhập hoặc được cấp quyền phù hợp để truy cập nội dung này."
            homeUrl={getHref('home')}
            dashboardUrl={getHref('account')}
            loginUrl={getHref('login')}
            isAdmin={false}
            isAuthenticated={isAuthenticated}
        />
    );
}

export function ClientServerErrorView() {
    const { getHref, isAuthenticated } = useClientNavigation();

    return (
        <ErrorPageLayout
            status={500}
            color="red"
            icon={<IconAlertTriangle size={32} />}
            headTitle="500 · Gián đoạn hệ thống"
            title="Hệ thống đang bảo trì hoặc gặp sự cố tạm thời"
            description="Xin quý Phật tử hoan hỷ thử tải lại trang sau ít phút hoặc liên hệ Văn phòng Tự viện để được hỗ trợ."
            homeUrl={getHref('home')}
            dashboardUrl={getHref('account')}
            loginUrl={getHref('login')}
            isAdmin={false}
            isAuthenticated={isAuthenticated}
        />
    );
}
