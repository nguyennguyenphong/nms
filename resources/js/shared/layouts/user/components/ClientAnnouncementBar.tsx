import { Marquee } from '@mantine/core';
import { useState } from 'react';

import { MOCK_ANNOUNCEMENTS } from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';

export default function ClientAnnouncementBar({
    onNavigate,
}: {
    onNavigate: (route: ClientRouteKey) => void;
}) {
    const [visible, setVisible] = useState(true);

    if (!visible || MOCK_ANNOUNCEMENTS.length === 0) {
        return null;
    }

    return (
        <div
            role="region"
            aria-label="Thông báo Phật sự"
            className="border-b border-amber-900/20 bg-gradient-to-r from-amber-900 via-amber-800 to-amber-900 text-amber-50"
        >
            <div className="mx-auto flex max-w-7xl items-center gap-2 px-3 py-1.5 sm:px-6 lg:px-8">
                <span className="inline-flex shrink-0 items-center rounded-full bg-amber-100/15 px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-amber-100 uppercase">
                    Thông báo
                </span>

                <div className="min-w-0 flex-1 overflow-hidden">
                    <Marquee
                        pauseOnHover
                        fadeEdges
                        fadeEdgeColor="#78350f"
                        fadeEdgeSize="24px"
                        duration={28000}
                        repeat={3}
                        gap="xl"
                    >
                        <div className="flex items-center gap-8 text-xs font-medium sm:text-sm">
                            {MOCK_ANNOUNCEMENTS.map((item) => (
                                <button
                                    key={item.id}
                                    type="button"
                                    onClick={() =>
                                        item.routeKey &&
                                        onNavigate(item.routeKey)
                                    }
                                    className="inline-flex items-center gap-2 whitespace-nowrap text-amber-50 transition-colors hover:text-amber-200"
                                >
                                    <span
                                        aria-hidden="true"
                                        className="h-1.5 w-1.5 rounded-full bg-amber-300"
                                    />
                                    <span>{item.title}</span>
                                </button>
                            ))}
                        </div>
                    </Marquee>
                </div>

                <button
                    type="button"
                    onClick={() => setVisible(false)}
                    aria-label="Đóng thanh thông báo"
                    title="Đóng thông báo"
                    className="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-amber-200 transition hover:bg-white/10 hover:text-white"
                >
                    <Icon name="x" size={14} />
                </button>
            </div>
        </div>
    );
}
