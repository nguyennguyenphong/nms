import { useState } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { MOCK_ANNOUNCEMENTS } from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';

export default function ClientAnnouncementBar({
    onNavigate,
}: {
    onNavigate: (route: ClientRouteKey) => void;
}) {
    const [index, setIndex] = useState(0);
    const [visible, setVisible] = useState(true);

    const current = MOCK_ANNOUNCEMENTS[index % MOCK_ANNOUNCEMENTS.length];

    if (!visible || !current) {
        return null;
    }

    return (
        <div className="border-b border-amber-900/15 bg-gradient-to-r from-amber-900 via-amber-800 to-amber-900 text-amber-50">
            <ClientContainer className="py-2">
                <div className="flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
                    <div className="flex min-w-0 flex-1 items-center gap-2">
                        <span className="inline-flex shrink-0 items-center rounded-full bg-amber-100/15 px-2 py-0.5 text-[11px] font-semibold tracking-wide text-amber-100 uppercase">
                            Thông báo
                        </span>
                        <span className="truncate font-medium">
                            {current.title}
                        </span>
                    </div>

                    <div className="flex items-center gap-2">
                        {current.routeKey && (
                            <button
                                type="button"
                                onClick={() => onNavigate(current.routeKey!)}
                                className="rounded-md bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-950 transition hover:bg-white"
                            >
                                {current.actionLabel ?? 'Xem chi tiết'}
                            </button>
                        )}
                        <button
                            type="button"
                            onClick={() => setIndex((prev) => prev + 1)}
                            className="rounded px-1.5 py-0.5 text-xs text-amber-200 hover:bg-white/10 hover:text-white"
                            title="Xem thông báo tiếp theo"
                        >
                            Tiếp ›
                        </button>
                        <button
                            type="button"
                            onClick={() => setVisible(false)}
                            aria-label="Đóng thông báo"
                            className="rounded p-1 text-amber-200 hover:bg-white/10 hover:text-white"
                        >
                            <Icon name="x" size={14} />
                        </button>
                    </div>
                </div>
            </ClientContainer>
        </div>
    );
}
