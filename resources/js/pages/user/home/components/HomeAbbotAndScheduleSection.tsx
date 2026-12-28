import {
    ClientAvatar,
    ClientBadge,
    ClientButton,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_ABBOT,
    MOCK_BUDDHIST_GROUPS,
    MOCK_DAILY_SCHEDULE,
    MOCK_TEMPLE_INFO,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';

export default function HomeAbbotAndScheduleSection({
    onNavigate,
}: {
    onNavigate: (route: ClientRouteKey) => void;
}) {
    return (
        <section className="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {/* Abbot & Temple Info (temple_abbots + temple_info) */}
            <div className="lg:col-span-7">
                <ClientCard
                    padding="lg"
                    className="h-full border-[#7c2d12]/20 bg-gradient-to-br from-[#fffdf8] via-white to-amber-50/40"
                >
                    <div className="flex flex-col gap-5 sm:flex-row sm:items-start">
                        <ClientAvatar
                            src={MOCK_ABBOT.avatar}
                            size={84}
                            label={MOCK_ABBOT.dharma_name}
                            className="ring-2 ring-[#7c2d12]/25"
                        />
                        <div className="min-w-0 flex-1">
                            <ClientBadge tone="amber" variant="light">
                                Lời Sách Tấn · {MOCK_ABBOT.rank_title}
                            </ClientBadge>
                            <h2 className="mt-2 text-xl font-bold text-stone-900">
                                {MOCK_ABBOT.dharma_name} ({MOCK_ABBOT.han_nom_name})
                            </h2>
                            <blockquote className="mt-3 rounded-xl border-l-4 border-[#7c2d12] bg-amber-50/60 p-3.5 text-sm leading-relaxed italic text-stone-800">
                                “{MOCK_ABBOT.message}”
                            </blockquote>
                            <p className="mt-3 text-sm leading-relaxed text-stone-600">
                                {MOCK_TEMPLE_INFO.description}
                            </p>
                            <div className="mt-4 flex flex-wrap gap-2">
                                <ClientButton
                                    size="xs"
                                    variant="soft"
                                    onClick={() => onNavigate('introduction')}
                                >
                                    Lịch sử & Thanh quy Tự viện
                                </ClientButton>
                                <ClientButton
                                    size="xs"
                                    variant="outline"
                                    onClick={() => onNavigate('monastic')}
                                >
                                    Danh sách Chư Tăng Ni
                                </ClientButton>
                            </div>
                        </div>
                    </div>
                </ClientCard>
            </div>

            {/* Daily Practice Schedule & Buddhist Groups (temple_rules + temple_buddhist_groups) */}
            <div className="lg:col-span-5">
                <ClientCard padding="lg" className="h-full">
                    <div className="mb-3 flex items-center justify-between">
                        <h2 className="text-lg font-bold text-stone-900">
                            Thời Khóa Tu Học Hằng Ngày
                        </h2>
                        <Icon name="clock" size={18} />
                    </div>
                    <div className="space-y-2.5">
                        {MOCK_DAILY_SCHEDULE.map((row) => (
                            <div
                                key={row.time}
                                className="flex items-start justify-between gap-3 rounded-xl bg-stone-50 px-3 py-2 text-xs"
                            >
                                <span className="shrink-0 font-bold text-[#7c2d12]">
                                    {row.time}
                                </span>
                                <span className="text-right font-medium text-stone-700">
                                    {row.activity}
                                </span>
                            </div>
                        ))}
                    </div>

                    <div className="mt-4 border-t border-stone-100 pt-3">
                        <div className="text-xs font-bold tracking-wide text-stone-500 uppercase">
                            Đạo tràng Sinh hoạt Định kỳ
                        </div>
                        <div className="mt-2 space-y-1.5">
                            {MOCK_BUDDHIST_GROUPS.map((g) => (
                                <div
                                    key={g.id}
                                    className="flex items-center justify-between text-xs text-stone-700"
                                >
                                    <span className="font-semibold">
                                        {g.name}
                                    </span>
                                    <span className="text-stone-500">
                                        {g.schedule}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>
                </ClientCard>
            </div>
        </section>
    );
}
