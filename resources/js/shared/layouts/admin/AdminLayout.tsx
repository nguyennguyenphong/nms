import { Head, usePage } from '@inertiajs/react';
import { AppShell, Container } from '@mantine/core';
import { useDisclosure } from '@mantine/hooks';
import type { ReactNode } from 'react';

import AdminHeader from '@/shared/layouts/admin/AdminHeader';
import AdminSidebar from '@/shared/layouts/admin/AdminSidebar';
import FlashNotifications from '@/shared/ui/feedback/FlashNotifications';
import type { AdminSharedProps } from '@/shared/types/admin';

interface AdminLayoutProps {
    title: string;
    children: ReactNode;
}

export default function AdminLayout({
    title,
    children,
}: AdminLayoutProps) {
    const [mobileOpened, { close, toggle }] = useDisclosure();
    const { admin } = usePage<AdminSharedProps>().props;

    return (
        <>
            <Head title={title} />

            <AppShell
                header={{ height: 68 }}
                navbar={{
                    width: 270,
                    breakpoint: 'md',
                    collapsed: { mobile: !mobileOpened },
                }}
                padding={{ base: 'sm', md: 'lg' }}
            >
                <AppShell.Header>
                    <AdminHeader
                        admin={admin}
                        title={title}
                        mobileOpened={mobileOpened}
                        onToggleMobile={toggle}
                    />
                </AppShell.Header>

                <AppShell.Navbar p="md" className="border-r border-slate-200 bg-white">
                    <AdminSidebar onNavigate={close} />
                </AppShell.Navbar>

                <AppShell.Main className="min-h-screen bg-slate-50">
                    <Container size="xl" py={{ base: 'md', md: 'xl' }}>
                        <FlashNotifications />
                        {children}
                    </Container>
                </AppShell.Main>
            </AppShell>
        </>
    );
}
