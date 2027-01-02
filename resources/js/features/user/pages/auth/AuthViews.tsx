import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import type { ReactNode } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientButton,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import { useClientValidatedForm } from '@/features/user/hooks/useClientValidatedForm';
import {
    forgotPasswordSchema,
    loginSchema,
    registerSchema,
    resetPasswordSchema,
    verifyOtpSchema,
} from '@/features/user/schemas/authSchemas';
import {
    AppGroup,
    AppPaper,
    AppStack,
    CheckboxField,
    FeedbackAlert,
    TextField,
} from '@/shared/ui';
import PasswordField from '@/shared/ui/forms/PasswordField';
import { AppText } from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

function AuthCardShell({
    title,
    subtitle,
    children,
}: {
    title: string;
    subtitle: string;
    children: ReactNode;
}) {
    return (
        <ClientContainer size="xs" className="py-4 sm:py-8">
            <AppPaper
                p={{ base: 'lg', sm: 'xl' }}
                radius="lg"
                withBorder
                className="border-amber-200/90 bg-white shadow-sm"
            >
                <AppStack gap="md">
                    <div className="flex flex-col items-center text-center">
                        <div className="flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-200 bg-amber-50 text-amber-800">
                            <ClientLotusEmblem className="h-7 w-7" />
                        </div>
                        <AppTitle order={1} className="mt-3 text-xl font-bold">
                            {title}
                        </AppTitle>
                        <AppText size="xs" c="dimmed" mt={4}>
                            {subtitle}
                        </AppText>
                    </div>
                    {children}
                </AppStack>
            </AppPaper>
        </ClientContainer>
    );
}

export function LoginView() {
    const { navigate, setIsAuthenticated } = useClientNavigation();
    const form = useClientValidatedForm({
        initialValues: {
            email: '',
            password: '',
            remember: true,
        },
        schema: loginSchema,
    });

    const handleSubmit = form.handleSubmit(() => {
        setIsAuthenticated(true);
        notifications.show({
            title: 'Đăng nhập Thành công',
            message: `Hoan hỷ chào đón quý Phật tử trở lại ${MOCK_TEMPLE_INFO.name}.`,
            color: 'teal',
        });
        navigate('account');
    });

    return (
        <>
            <Head title="Đăng nhập Phật tử" />
            <AuthCardShell
                title="Đăng nhập Cổng Phật tử"
                subtitle={MOCK_TEMPLE_INFO.name}
            >
                <form onSubmit={handleSubmit} noValidate>
                    <AppStack gap="md">
                        <TextField
                            label="Email hoặc Số điện thoại"
                            placeholder="dieutam.phattu@example.vn"
                            autoComplete="username"
                            required
                            value={form.values.email}
                            error={form.errors.email}
                            aria-invalid={Boolean(form.errors.email)}
                            onChange={(e) =>
                                form.setField('email', e.currentTarget.value)
                            }
                        />
                        <PasswordField
                            label="Mật khẩu"
                            placeholder="Nhập mật khẩu"
                            autoComplete="current-password"
                            required
                            value={form.values.password}
                            error={form.errors.password}
                            aria-invalid={Boolean(form.errors.password)}
                            onChange={(e) =>
                                form.setField('password', e.currentTarget.value)
                            }
                        />
                        <AppGroup justify="space-between">
                            <CheckboxField
                                label="Ghi nhớ đăng nhập"
                                checked={form.values.remember}
                                onChange={(e) =>
                                    form.setField(
                                        'remember',
                                        e.currentTarget.checked,
                                    )
                                }
                            />
                            <button
                                type="button"
                                onClick={() => navigate('forgot-password')}
                                className="text-xs font-semibold text-amber-800 hover:underline"
                            >
                                Quên mật khẩu?
                            </button>
                        </AppGroup>
                        <ClientButton
                            type="submit"
                            variant="primary"
                            fullWidth
                            loading={form.isSubmitting}
                        >
                            Đăng nhập
                        </ClientButton>
                        <div className="text-center text-xs text-stone-600">
                            Chưa có tài khoản Phật tử?{' '}
                            <button
                                type="button"
                                onClick={() => navigate('register')}
                                className="font-semibold text-amber-800 hover:underline"
                            >
                                Đăng ký ngay
                            </button>
                        </div>
                    </AppStack>
                </form>
            </AuthCardShell>
        </>
    );
}

export function RegisterView() {
    const { navigate, setIsAuthenticated } = useClientNavigation();
    const form = useClientValidatedForm({
        initialValues: {
            full_name: '',
            dharma_name: '',
            email: '',
            password: '',
        },
        schema: registerSchema,
    });

    const handleSubmit = form.handleSubmit(() => {
        setIsAuthenticated(true);
        notifications.show({
            title: 'Tạo Tài khoản Thành công',
            message: 'Tài khoản Phật tử của quý vị đã được khởi tạo.',
            color: 'teal',
        });
        navigate('account');
    });

    return (
        <>
            <Head title="Đăng ký Tài khoản Phật tử" />
            <AuthCardShell
                title="Đăng ký Tài khoản Phật tử"
                subtitle="Kết nối lịch khóa tu, Điệp Quy y và lịch sử công đức"
            >
                <form onSubmit={handleSubmit} noValidate>
                    <AppStack gap="md">
                        <TextField
                            label="Họ và tên (Thế danh)"
                            placeholder="Nguyễn Văn A"
                            autoComplete="name"
                            required
                            value={form.values.full_name}
                            error={form.errors.full_name}
                            aria-invalid={Boolean(form.errors.full_name)}
                            onChange={(e) =>
                                form.setField(
                                    'full_name',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        <TextField
                            label="Pháp danh (nếu đã Quy y)"
                            placeholder="Ví dụ: Thiện Đức"
                            value={form.values.dharma_name}
                            error={form.errors.dharma_name}
                            aria-invalid={Boolean(form.errors.dharma_name)}
                            onChange={(e) =>
                                form.setField(
                                    'dharma_name',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        <TextField
                            label="Email"
                            type="email"
                            placeholder="phattu@example.vn"
                            autoComplete="email"
                            required
                            value={form.values.email}
                            error={form.errors.email}
                            aria-invalid={Boolean(form.errors.email)}
                            onChange={(e) =>
                                form.setField('email', e.currentTarget.value)
                            }
                        />
                        <PasswordField
                            label="Mật khẩu"
                            placeholder="Tối thiểu 8 ký tự"
                            autoComplete="new-password"
                            required
                            value={form.values.password}
                            error={form.errors.password}
                            aria-invalid={Boolean(form.errors.password)}
                            onChange={(e) =>
                                form.setField('password', e.currentTarget.value)
                            }
                        />
                        <ClientButton
                            type="submit"
                            variant="primary"
                            fullWidth
                            loading={form.isSubmitting}
                        >
                            Đăng ký Tài khoản
                        </ClientButton>
                        <div className="text-center text-xs text-stone-600">
                            Đã có tài khoản?{' '}
                            <button
                                type="button"
                                onClick={() => navigate('login')}
                                className="font-semibold text-amber-800 hover:underline"
                            >
                                Đăng nhập
                            </button>
                        </div>
                    </AppStack>
                </form>
            </AuthCardShell>
        </>
    );
}

export function ForgotPasswordView() {
    const { navigate } = useClientNavigation();
    const form = useClientValidatedForm({
        initialValues: {
            email: '',
        },
        schema: forgotPasswordSchema,
    });

    const handleSubmit = form.handleSubmit(() => {
        notifications.show({
            title: 'Đã gửi mã OTP',
            message: 'Mã xác thực 6 chữ số đã được gửi tới email của quý vị.',
            color: 'teal',
        });
        navigate('verify-otp');
    });

    return (
        <>
            <Head title="Quên mật khẩu" />
            <AuthCardShell
                title="Khôi phục Mật khẩu"
                subtitle="Nhập email đã đăng ký để nhận mã xác thực OTP"
            >
                <form onSubmit={handleSubmit} noValidate>
                    <AppStack gap="md">
                        <TextField
                            label="Email tài khoản"
                            type="email"
                            placeholder="phattu@example.vn"
                            autoComplete="email"
                            required
                            value={form.values.email}
                            error={form.errors.email}
                            aria-invalid={Boolean(form.errors.email)}
                            onChange={(e) =>
                                form.setField('email', e.currentTarget.value)
                            }
                        />
                        <ClientButton
                            type="submit"
                            variant="primary"
                            fullWidth
                            loading={form.isSubmitting}
                        >
                            Gửi mã OTP
                        </ClientButton>
                        <ClientButton
                            variant="ghost"
                            fullWidth
                            disabled={form.isSubmitting}
                            onClick={() => navigate('login')}
                        >
                            Quay lại Đăng nhập
                        </ClientButton>
                    </AppStack>
                </form>
            </AuthCardShell>
        </>
    );
}

export function VerifyOtpView() {
    const { navigate } = useClientNavigation();
    const form = useClientValidatedForm({
        initialValues: {
            otp: '',
        },
        schema: verifyOtpSchema,
    });

    const handleSubmit = form.handleSubmit(() => {
        notifications.show({
            title: 'Xác thực OTP Thành công',
            message: 'Vui lòng thiết lập mật khẩu mới cho tài khoản.',
            color: 'teal',
        });
        navigate('reset-password');
    });

    return (
        <>
            <Head title="Xác thực mã OTP" />
            <AuthCardShell
                title="Xác thực Mã OTP"
                subtitle="Vui lòng nhập mã 6 chữ số vừa được gửi đến email của quý vị"
            >
                <form onSubmit={handleSubmit} noValidate>
                    <AppStack gap="md">
                        <FeedbackAlert color="amber" variant="light">
                            Mã OTP có hiệu lực trong vòng 5 phút.
                        </FeedbackAlert>
                        <TextField
                            label="Mã xác thực OTP"
                            placeholder="123456"
                            inputMode="numeric"
                            autoComplete="one-time-code"
                            maxLength={6}
                            required
                            value={form.values.otp}
                            error={form.errors.otp}
                            aria-invalid={Boolean(form.errors.otp)}
                            onChange={(e) =>
                                form.setField('otp', e.currentTarget.value)
                            }
                        />
                        <ClientButton
                            type="submit"
                            variant="primary"
                            fullWidth
                            loading={form.isSubmitting}
                        >
                            Xác nhận OTP
                        </ClientButton>
                    </AppStack>
                </form>
            </AuthCardShell>
        </>
    );
}

export function ResetPasswordView() {
    const { navigate } = useClientNavigation();
    const form = useClientValidatedForm({
        initialValues: {
            password: '',
            password_confirmation: '',
        },
        schema: resetPasswordSchema,
    });

    const handleSubmit = form.handleSubmit(() => {
        notifications.show({
            title: 'Đặt lại Mật khẩu Thành công',
            message: 'Quý Phật tử có thể đăng nhập bằng mật khẩu mới.',
            color: 'teal',
        });
        navigate('login');
    });

    return (
        <>
            <Head title="Đặt lại mật khẩu" />
            <AuthCardShell
                title="Đặt lại Mật khẩu Mới"
                subtitle="Thiết lập mật khẩu an toàn cho tài khoản Phật tử"
            >
                <form onSubmit={handleSubmit} noValidate>
                    <AppStack gap="md">
                        <PasswordField
                            label="Mật khẩu mới"
                            placeholder="Tối thiểu 8 ký tự"
                            autoComplete="new-password"
                            required
                            value={form.values.password}
                            error={form.errors.password}
                            aria-invalid={Boolean(form.errors.password)}
                            onChange={(e) =>
                                form.setField('password', e.currentTarget.value)
                            }
                        />
                        <PasswordField
                            label="Xác nhận mật khẩu mới"
                            placeholder="Nhập lại mật khẩu mới"
                            autoComplete="new-password"
                            required
                            value={form.values.password_confirmation}
                            error={form.errors.password_confirmation}
                            aria-invalid={Boolean(
                                form.errors.password_confirmation,
                            )}
                            onChange={(e) =>
                                form.setField(
                                    'password_confirmation',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        <ClientButton
                            type="submit"
                            variant="primary"
                            fullWidth
                            loading={form.isSubmitting}
                        >
                            Lưu mật khẩu mới
                        </ClientButton>
                    </AppStack>
                </form>
            </AuthCardShell>
        </>
    );
}
