import ClientRetreatEventCard from '@/features/user/components/ClientRetreatEventCard';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import {
    MOCK_EVENTS,
    MOCK_RETREATS,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';

export default function HomeRetreatsSection({
    onNavigate,
}: {
    onNavigate: (route: ClientRouteKey) => void;
}) {
    return (
        <section aria-label="Khóa tu và Đại lễ sắp diễn ra">
            <ClientSectionHeader
                eyebrow="Tu học & Nghi lễ"
                title="Khóa tu & Đại lễ Sắp diễn ra"
                description="Quý Phật tử có thể xem thời khóa chi tiết và đăng ký tham dự trực tuyến."
                actionLabel="Xem toàn bộ lịch tu"
                onAction={() => onNavigate('ritual-retreat')}
            />
            <div className="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                {MOCK_RETREATS.map((retreat) => (
                    <ClientRetreatEventCard
                        key={`retreat-${retreat.id}`}
                        title={retreat.retreat_name}
                        categoryName={retreat.category_name}
                        description={retreat.description}
                        timeRange={`${retreat.start_time_formatted} – ${retreat.end_time_formatted}`}
                        location={retreat.location}
                        thumbnail={retreat.thumbnail}
                        currentParticipants={retreat.current_participants}
                        maxParticipants={retreat.max_participants}
                        feeAmount={retreat.fee_amount}
                        statusLabel={retreat.status_label}
                        onAction={() => onNavigate('ritual-retreat')}
                    />
                ))}
                {MOCK_EVENTS.slice(0, 1).map((ev) => (
                    <ClientRetreatEventCard
                        key={`event-${ev.id}`}
                        title={ev.title}
                        categoryName={ev.category_name}
                        description={ev.description}
                        timeRange={`${ev.start_date_formatted} – ${ev.end_date_formatted}`}
                        location={ev.location}
                        thumbnail={ev.thumbnail}
                        currentParticipants={ev.current_participants}
                        maxParticipants={ev.max_participants}
                        statusLabel={ev.status_label}
                        statusColor="amber"
                        onAction={() => onNavigate('ritual-retreat')}
                    />
                ))}
            </div>
        </section>
    );
}
