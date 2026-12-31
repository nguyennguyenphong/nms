import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { LoginView } from '@/features/user/pages/auth/AuthViews';

export default function LoginPage() {
    return (
        <ClientPortalShell initialRoute="login">
            <LoginView />
        </ClientPortalShell>
    );
}
