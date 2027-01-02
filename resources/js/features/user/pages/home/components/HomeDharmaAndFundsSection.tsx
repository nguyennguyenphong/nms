import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import {
    ClientBadge,
    ClientButton,
    ClientCard,
    ClientProgress,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_DHARMA_VOICES,
    MOCK_DONATION_FUNDS,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { OptimizedImage } from '@/shared/ui';

export default function HomeDharmaAndFundsSection({
    onNavigate,
    onOpenDonation,
}: {
    onNavigate: (route: ClientRouteKey) => void;
    onOpenDonation: () => void;
}) {
    return (
        <section
            aria-label="Pháp âm và các quỹ hộ trì"
            className="grid grid-cols-1 gap-6 lg:grid-cols-12"
        >
            <div className="lg:col-span-7">
                <ClientSectionHeader
                    eyebrow="Pháp âm Khai thị"
                    title="Bài giảng & Pháp thoại Chọn lọc"
                    actionLabel="Kho Pháp âm"
                    onAction={() => onNavigate('dharma-voice')}
                />
                <div className="space-y-3">
                    {MOCK_DHARMA_VOICES.map((voice) => (
                        <button
                            key={voice.id}
                            type="button"
                            onClick={() => onNavigate('dharma-voice')}
                            className="block w-full text-left"
                        >
                            <ClientCard className="transition hover:border-amber-300 hover:shadow-sm">
                                <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <OptimizedImage
                                        src={voice.thumbnail}
                                        alt={voice.title}
                                        width={256}
                                        height={192}
                                        className="h-24 w-full shrink-0 rounded-xl object-cover sm:w-32"
                                    />
                                    <div className="min-w-0 flex-1">
                                        <div className="mb-1 flex items-center gap-2">
                                            <ClientBadge
                                                tone="amber"
                                                variant="light"
                                            >
                                                {voice.type_label}
                                            </ClientBadge>
                                            <span className="text-xs text-stone-500">
                                                {voice.duration_formatted}
                                            </span>
                                        </div>
                                        <h3 className="line-clamp-1 text-base font-bold text-stone-900">
                                            {voice.title}
                                        </h3>
                                        <p className="mt-1 text-xs text-stone-500">
                                            Giảng sư: {voice.monastic_name} ·{' '}
                                            {voice.view_count.toLocaleString(
                                                'vi-VN',
                                            )}{' '}
                                            lượt nghe
                                        </p>
                                    </div>
                                </div>
                            </ClientCard>
                        </button>
                    ))}
                </div>
            </div>

            <div className="lg:col-span-5">
                <ClientSectionHeader
                    eyebrow="Minh bạch Công đức"
                    title="Các Quỹ Hộ Trì & Từ Thiện"
                    actionLabel="Chi tiết"
                    onAction={() => onNavigate('donation')}
                />
                <div className="space-y-3">
                    {MOCK_DONATION_FUNDS.map((fund) => {
                        const pct = Math.min(
                            100,
                            Math.round(
                                (fund.current_amount / fund.target_amount) *
                                    100,
                            ),
                        );
                        return (
                            <ClientCard key={fund.id}>
                                <h3 className="text-base font-bold text-stone-900">
                                    {fund.fund_name}
                                </h3>
                                <p className="mt-1 text-xs text-stone-600">
                                    {fund.description}
                                </p>
                                <div className="mt-3">
                                    <div className="mb-1.5 flex items-center justify-between text-xs">
                                        <span className="font-semibold text-amber-900">
                                            {fund.current_amount.toLocaleString(
                                                'vi-VN',
                                            )}{' '}
                                            đ
                                        </span>
                                        <span className="text-stone-500">
                                            Mục tiêu:{' '}
                                            {fund.target_amount.toLocaleString(
                                                'vi-VN',
                                            )}{' '}
                                            đ ({pct}%)
                                        </span>
                                    </div>
                                    <ClientProgress value={pct} />
                                </div>
                            </ClientCard>
                        );
                    })}
                    <ClientButton
                        variant="primary"
                        fullWidth
                        onClick={onOpenDonation}
                    >
                        Phát tâm Cúng dường Trực tuyến
                    </ClientButton>
                </div>
            </div>
        </section>
    );
}
