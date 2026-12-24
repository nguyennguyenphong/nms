import { notifications } from '@mantine/notifications';
import { useState, type SyntheticEvent } from 'react';

import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_USER_SESSIONS } from '@/features/user/data/mockPortalData';
import type { ClientUserSessionRecord } from '@/features/user/types';
import { DataTable, SectionCard } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import PasswordField from '@/shared/ui/forms/PasswordField';

export default function AccountSecurityTab() {
    const [sessions, setSessions] =
        useState<ClientUserSessionRecord[]>(MOCK_USER_SESSIONS);

    const handleChangePassword = (event: SyntheticEvent) => {
        event.preventDefault();
        notifications.show({
            title: 'Đổi Mật khẩu Thành công',
            message: 'Mật khẩu bảo vệ tài khoản của quý vị đã được cập nhật.',
            color: 'teal',
        });
    };

    const sessionColumns: DataTableColumn<ClientUserSessionRecord>[] = [
        { accessor: 'device', title: 'Thiết bị' },
        { accessor: 'browser', title: 'Trình duyệt' },
        { accessor: 'ip_address', title: 'Địa chỉ IP' },
        { accessor: 'last_active', title: 'Hoạt động gần nhất' },
        {
            accessor: 'id',
            title: 'Thao tác',
            textAlign: 'right',
            render: (row) =>
                row.is_current ? (
                    <ClientBadge tone="teal" variant="light">
                        Phiên hiện tại
                    </ClientBadge>
                ) : (
                    <button
                        type="button"
                        onClick={() => {
                            setSessions((prev) =>
                                prev.filter((s) => s.id !== row.id),
                            );
                            notifications.show({
                                title: 'Đã đăng xuất thiết bị',
                                message: `Đã thu hồi phiên trên ${row.device}.`,
                                color: 'teal',
                            });
                        }}
                        className="text-xs font-semibold text-red-600 hover:underline"
                    >
                        Đăng xuất
                    </button>
                ),
        },
    ];

    return (
        <div className="space-y-6">
            <SectionCard title="Đổi Mật khẩu Đăng nhập">
                <form
                    onSubmit={handleChangePassword}
                    className="max-w-lg space-y-4"
                >
                    <PasswordField label="Mật khẩu hiện tại" required />
                    <PasswordField label="Mật khẩu mới" required />
                    <PasswordField label="Xác nhận mật khẩu mới" required />
                    <div>
                        <ClientButton type="submit" variant="primary">
                            Cập nhật Mật khẩu
                        </ClientButton>
                    </div>
                </form>
            </SectionCard>

            <SectionCard
                title="Phiên Đăng nhập Đang hoạt động"
                description="Quản lý các thiết bị đang đăng nhập tài khoản Phật tử của quý vị."
            >
                <DataTable
                    columns={sessionColumns}
                    records={sessions}
                    idAccessor="id"
                    emptyTitle="Không có phiên đăng nhập nào"
                />
            </SectionCard>
        </div>
    );
}
