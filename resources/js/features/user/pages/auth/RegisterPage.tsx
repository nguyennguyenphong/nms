import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { RegisterView } from '@/features/user/pages/auth/AuthViews';

export default function RegisterPage() {
    return (
        <ClientPortalShell initialRoute="register">
            <RegisterView />
        </ClientPortalShell>
    );
}
