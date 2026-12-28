import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useState, type ReactNode, type SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientButton,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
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
                        <AppTitle order={2} className="mt-3 text-xl font-bold">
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
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [remember, setRemember] = useState(true);

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        setIsAuthenticated(true);
        notifications.show({
            title: 'Đăng nhập Thành công',
            message: `Hoan hỷ chào đón quý Phật tử trở lại ${MOCK_TEMPLE_INFO.name}.`,
            color: 'teal',
        });
        navigate('account');
    };

    return (
        <>
            <Head title="Đăng nhập Phật tử" />
            <AuthCardShell
                title="Đăng nhập Cổng Phật tử"
                subtitle={MOCK_TEMPLE_INFO.name}
            >
                <form onSubmit={handleSubmit}>
                    <AppStack gap="md">
                        <TextField
                            label="Email hoặc Số điện thoại"
                            placeholder="dieutam.phattu@example.vn"
                            required
                            value={email}
                            onChange={(e) => setEmail(e.currentTarget.value)}
                        />
                        <PasswordField
                            label="Mật khẩu"
                            placeholder="Nhập mật khẩu"
                            required
                            value={password}
                            onChange={(e) => setPassword(e.currentTarget.value)}
                        />
                        <AppGroup justify="space-between">
                            <CheckboxField
                                label="Ghi nhớ đăng nhập"
                                checked={remember}
                                onChange={(e) =>
                                    setRemember(e.currentTarget.checked)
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
                        <ClientButton type="submit" variant="primary" fullWidth>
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
    const [fullName, setFullName] = useState('');
    const [dharmaName, setDharmaName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        setIsAuthenticated(true);
        notifications.show({
            title: 'Tạo Tài khoản Thành công',
            message: 'Tài khoản Phật tử của quý vị đã được khởi tạo.',
            color: 'teal',
        });
        navigate('account');
    };

    return (
        <>
            <Head title="Đăng ký Tài khoản Phật tử" />
            <AuthCardShell
                title="Đăng ký Tài khoản Phật tử"
                subtitle="Kết nối lịch khóa tu, Điệp Quy y và lịch sử công đức"
            >
                <form onSubmit={handleSubmit}>
                    <AppStack gap="md">
                        <TextField
                            label="Họ và tên (Thế danh)"
                            placeholder="Nguyễn Văn A"
                            required
                            value={fullName}
                            onChange={(e) => setFullName(e.currentTarget.value)}
                        />
                        <TextField
                            label="Pháp danh (nếu đã Quy y)"
                            placeholder="Ví dụ: Thiện Đức"
                            value={dharmaName}
                            onChange={(e) => setDharmaName(e.currentTarget.value)}
                        />
                        <TextField
                            label="Email"
                            type="email"
                            placeholder="phattu@example.vn"
                            required
                            value={email}
                            onChange={(e) => setEmail(e.currentTarget.value)}
                        />
                        <PasswordField
                            label="Mật khẩu"
                            placeholder="Tối thiểu 8 ký tự"
                            required
                            value={password}
                            onChange={(e) => setPassword(e.currentTarget.value)}
                        />
                        <ClientButton type="submit" variant="primary" fullWidth>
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
    const [email, setEmail] = useState('');

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        notifications.show({
            title: 'Đã gửi mã OTP',
            message: 'Mã xác thực 6 chữ số đã được gửi tới email của quý vị.',
            color: 'teal',
        });
        navigate('verify-otp');
    };

    return (
        <>
            <Head title="Quên mật khẩu" />
            <AuthCardShell
                title="Khôi phục Mật khẩu"
                subtitle="Nhập email đã đăng ký để nhận mã xác thực OTP"
            >
                <form onSubmit={handleSubmit}>
                    <AppStack gap="md">
                        <TextField
                            label="Email tài khoản"
                            type="email"
                            placeholder="phattu@example.vn"
                            required
                            value={email}
                            onChange={(e) => setEmail(e.currentTarget.value)}
                        />
                        <ClientButton type="submit" variant="primary" fullWidth>
                            Gửi mã OTP
                        </ClientButton>
                        <ClientButton
                            variant="ghost"
                            fullWidth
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
    const [otp, setOtp] = useState('');

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        notifications.show({
            title: 'Xác thực OTP Thành công',
            message: 'Vui lòng thiết lập mật khẩu mới cho tài khoản.',
            color: 'teal',
        });
        navigate('reset-password');
    };

    return (
        <>
            <Head title="Xác thực mã OTP" />
            <AuthCardShell
                title="Xác thực Mã OTP"
                subtitle="Vui lòng nhập mã 6 chữ số vừa được gửi đến email của quý vị"
            >
                <form onSubmit={handleSubmit}>
                    <AppStack gap="md">
                        <FeedbackAlert color="amber" variant="light">
                            Mã OTP có hiệu lực trong vòng 5 phút.
                        </FeedbackAlert>
                        <TextField
                            label="Mã xác thực OTP"
                            placeholder="123456"
                            required
                            value={otp}
                            onChange={(e) => setOtp(e.currentTarget.value)}
                        />
                        <ClientButton type="submit" variant="primary" fullWidth>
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
    const [password, setPassword] = useState('');
    const [confirm, setConfirm] = useState('');

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (password !== confirm) {
            notifications.show({
                title: 'Mật khẩu chưa khớp',
                message: 'Vui lòng kiểm tra lại mật khẩu xác nhận.',
                color: 'orange',
            });
            return;
        }
        notifications.show({
            title: 'Đặt lại Mật khẩu Thành công',
            message: 'Quý Phật tử có thể đăng nhập bằng mật khẩu mới.',
            color: 'teal',
        });
        navigate('login');
    };

    return (
        <>
            <Head title="Đặt lại mật khẩu" />
            <AuthCardShell
                title="Đặt lại Mật khẩu Mới"
                subtitle="Thiết lập mật khẩu an toàn cho tài khoản Phật tử"
            >
                <form onSubmit={handleSubmit}>
                    <AppStack gap="md">
                        <PasswordField
                            label="Mật khẩu mới"
                            required
                            value={password}
                            onChange={(e) => setPassword(e.currentTarget.value)}
                        />
                        <PasswordField
                            label="Xác nhận mật khẩu mới"
                            required
                            value={confirm}
                            onChange={(e) => setConfirm(e.currentTarget.value)}
                        />
                        <ClientButton type="submit" variant="primary" fullWidth>
                            Lưu mật khẩu mới
                        </ClientButton>
                    </AppStack>
                </form>
            </AuthCardShell>
        </>
    );
}
