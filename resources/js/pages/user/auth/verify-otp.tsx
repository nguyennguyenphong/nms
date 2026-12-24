import { VerifyOtpView } from '@/pages/user/auth/AuthPages';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function VerifyOtpPage() {
    return (
        <ClientPortalShell initialRoute="verify-otp">
            <VerifyOtpView />
        </ClientPortalShell>
    );
}
