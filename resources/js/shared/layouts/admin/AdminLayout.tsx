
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

const FOOTER_HEIGHT = 40;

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
                footer={{ height: FOOTER_HEIGHT }}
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

                <AppShell.Navbar p="md">
                    <AdminSidebar onNavigate={close} />
                </AppShell.Navbar>

                <AppShell.Main>
                    <Container fluid className="pb-16">
                        <FlashNotifications />
                        {children}
                    </Container>
                </AppShell.Main>

                <AppShell.Footer>
                    <Container
                        fluid
                        h={FOOTER_HEIGHT}
                        className="flex items-center justify-center"
                    >
                        <span className="text-sm text-slate-500">
                            &copy; {new Date().getFullYear()} NMS. All rights reserved.
                        </span>
                    </Container>
                </AppShell.Footer>
            </AppShell>
        </>
    );
}
