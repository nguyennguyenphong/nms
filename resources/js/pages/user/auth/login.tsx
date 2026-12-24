import { LoginView } from '@/pages/user/auth/AuthPages';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function LoginPage() {
    return (
        <ClientPortalShell initialRoute="login">
            <LoginView />
        </ClientPortalShell>
    );
}
