import { notifications } from '@mantine/notifications';
import { useState } from 'react';

import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_USER_SESSIONS } from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import { accountChangePasswordSchema } from '@/features/user/schemas/accountSchemas';
import type { ClientUserSessionRecord } from '@/features/user/types';
import { DataTable, SectionCard } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import PasswordField from '@/shared/ui/forms/PasswordField';

export default function AccountSecurityTab() {
    const [sessions, setSessions] =
        useState<ClientUserSessionRecord[]>(MOCK_USER_SESSIONS);

    const passwordForm = useClientValidatedForm({
        initialValues: {
            current_password: '',
            new_password: '',
            new_password_confirmation: '',
        },
        schema: accountChangePasswordSchema,
    });

    const handleChangePassword = passwordForm.handleSubmit(() => {
        notifications.show({
            title: 'Đổi Mật khẩu Thành công',
            message: 'Mật khẩu bảo vệ tài khoản của quý vị đã được cập nhật.',
            color: 'teal',
        });
        passwordForm.reset();
    });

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
                        aria-label={`Đăng xuất phiên ${row.device}`}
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
                    noValidate
                    className="max-w-lg space-y-4"
                >
                    <PasswordField
                        label="Mật khẩu hiện tại"
                        autoComplete="current-password"
                        required
                        value={passwordForm.values.current_password}
                        error={passwordForm.errors.current_password}
                        aria-invalid={Boolean(
                            passwordForm.errors.current_password,
                        )}
                        onChange={(e) =>
                            passwordForm.setField(
                                'current_password',
                                e.currentTarget.value,
                            )
                        }
                    />
                    <PasswordField
                        label="Mật khẩu mới"
                        placeholder="Tối thiểu 8 ký tự"
                        autoComplete="new-password"
                        required
                        value={passwordForm.values.new_password}
                        error={passwordForm.errors.new_password}
                        aria-invalid={Boolean(passwordForm.errors.new_password)}
                        onChange={(e) =>
                            passwordForm.setField(
                                'new_password',
                                e.currentTarget.value,
                            )
                        }
                    />
                    <PasswordField
                        label="Xác nhận mật khẩu mới"
                        placeholder="Nhập lại mật khẩu mới"
                        autoComplete="new-password"
                        required
                        value={passwordForm.values.new_password_confirmation}
                        error={passwordForm.errors.new_password_confirmation}
                        aria-invalid={Boolean(
                            passwordForm.errors.new_password_confirmation,
                        )}
                        onChange={(e) =>
                            passwordForm.setField(
                                'new_password_confirmation',
                                e.currentTarget.value,
                            )
                        }
                    />
                    <div>
                        <ClientButton
                            type="submit"
                            variant="primary"
                            loading={passwordForm.isSubmitting}
                        >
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
