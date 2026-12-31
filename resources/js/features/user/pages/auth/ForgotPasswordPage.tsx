import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { ForgotPasswordView } from '@/features/user/pages/auth/AuthViews';

export default function ForgotPasswordPage() {
    return (
        <ClientPortalShell initialRoute="forgot-password">
            <ForgotPasswordView />
        </ClientPortalShell>
    );
}
