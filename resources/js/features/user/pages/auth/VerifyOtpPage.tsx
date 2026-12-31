import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { VerifyOtpView } from '@/features/user/pages/auth/AuthViews';

export default function VerifyOtpPage() {
    return (
        <ClientPortalShell initialRoute="verify-otp">
            <VerifyOtpView />
        </ClientPortalShell>
    );
}
