import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { ResetPasswordView } from '@/features/user/pages/auth/AuthViews';

export default function ResetPasswordPage() {
    return (
        <ClientPortalShell initialRoute="reset-password">
            <ResetPasswordView />
        </ClientPortalShell>
    );
}
