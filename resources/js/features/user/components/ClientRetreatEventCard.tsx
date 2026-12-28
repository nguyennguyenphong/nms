import {
    ClientBadge,
    ClientButton,
    ClientCard,
    ClientProgress,
} from '@/features/user/components/ui/ClientPrimitives';
import { OptimizedImage } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

export interface ClientRetreatEventCardProps {
    title: string;
    categoryName: string;
    description: string;
    timeRange: string;
    location: string;
    thumbnail: string;
    currentParticipants: number;
    maxParticipants: number | null;
    feeAmount?: number | null;
    statusLabel: string;
    statusColor?: 'teal' | 'amber';
    actionLabel?: string;
    onAction: () => void;
}

export default function ClientRetreatEventCard({
    title,
    categoryName,
    description,
    timeRange,
    location,
    thumbnail,
    currentParticipants,
    maxParticipants,
    feeAmount = 0,
    statusLabel,
    statusColor = 'teal',
    actionLabel = 'Đăng ký tham dự',
    onAction,
}: ClientRetreatEventCardProps) {
    const capacityPercent =
        maxParticipants && maxParticipants > 0
            ? Math.min(
                  100,
                  Math.round((currentParticipants / maxParticipants) * 100),
              )
            : 0;

    return (
        <ClientCard
            padding="none"
            className="flex h-full flex-col overflow-hidden transition-all duration-200 hover:border-amber-300 hover:shadow-md"
        >
            <div className="relative aspect-16/9 overflow-hidden bg-stone-100">
                <OptimizedImage
                    src={thumbnail}
                    alt={title}
                    width={640}
                    height={360}
                    className="h-full w-full object-cover"
                />
                <div className="absolute top-3 right-3 left-3 flex items-center justify-between gap-2">
                    <ClientBadge tone="amber" variant="filled">
                        {categoryName}
                    </ClientBadge>
                    <ClientBadge tone={statusColor} variant="filled">
                        {statusLabel}
                    </ClientBadge>
                </div>
            </div>

            <div className="flex flex-1 flex-col p-4 sm:p-5">
                <h3 className="text-base font-bold text-stone-900">{title}</h3>

                <p className="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-stone-600">
                    {description}
                </p>

                <div className="mt-4 space-y-1.5 rounded-xl bg-stone-50 p-3 text-xs text-stone-700">
                    <div className="flex items-center gap-2">
                        <Icon name="calendarEvent" size={15} />
                        <span>{timeRange}</span>
                    </div>
                    <div className="flex items-center gap-2">
                        <Icon name="building" size={15} />
                        <span>{location}</span>
                    </div>
                    <div className="flex items-center gap-2">
                        <Icon name="cash" size={15} />
                        <span className="font-semibold text-amber-900">
                            {feeAmount && feeAmount > 0
                                ? `${feeAmount.toLocaleString('vi-VN')} VNĐ (Hộ trì chi phí)`
                                : 'Miễn phí · Tùy tâm công đức'}
                        </span>
                    </div>
                </div>

                {maxParticipants !== null && maxParticipants > 0 && (
                    <div className="mt-4">
                        <div className="mb-1.5 flex items-center justify-between text-xs">
                            <span className="text-stone-500">Số lượng đăng ký</span>
                            <span className="font-semibold text-stone-800">
                                {currentParticipants}/{maxParticipants} Phật tử
                            </span>
                        </div>
                        <ClientProgress
                            value={capacityPercent}
                            tone={capacityPercent >= 90 ? 'orange' : 'teal'}
                        />
                    </div>
                )}

                <div className="mt-4 pt-2">
                    <ClientButton variant="primary" fullWidth onClick={onAction}>
                        {actionLabel}
                    </ClientButton>
                </div>
            </div>
        </ClientCard>
    );
}
