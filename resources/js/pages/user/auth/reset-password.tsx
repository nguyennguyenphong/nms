import { ResetPasswordView } from '@/pages/user/auth/AuthPages';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function ResetPasswordPage() {
    return (
        <ClientPortalShell initialRoute="reset-password">
            <ResetPasswordView />
        </ClientPortalShell>
    );
}
