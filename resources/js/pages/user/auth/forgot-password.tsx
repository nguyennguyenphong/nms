import { ForgotPasswordView } from '@/pages/user/auth/AuthPages';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function ForgotPasswordPage() {
    return (
        <ClientPortalShell initialRoute="forgot-password">
            <ForgotPasswordView />
        </ClientPortalShell>
    );
}
