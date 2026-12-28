import {
    ClientBadge,
    ClientCard,
} from '@/features/user/components/ui/ClientPrimitives';
import type { ClientNewsItem } from '@/features/user/types';
import { OptimizedImage } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

export interface ClientArticleCardProps {
    item: ClientNewsItem;
    onOpen: (item: ClientNewsItem) => void;
}

export default function ClientArticleCard({
    item,
    onOpen,
}: ClientArticleCardProps) {
    return (
        <button
            type="button"
            onClick={() => onOpen(item)}
            className="block h-full w-full text-left"
        >
            <ClientCard
                padding="none"
                className="group flex h-full flex-col overflow-hidden transition-all duration-200 hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md"
            >
                <div className="relative aspect-16/10 overflow-hidden bg-stone-100">
                    <OptimizedImage
                        src={item.thumbnail}
                        alt={item.title}
                        width={640}
                        height={400}
                        className="h-full w-full object-cover transition-transform duration-500 will-change-transform group-hover:scale-105"
                    />
                    <div className="absolute top-3 left-3 flex flex-wrap gap-1.5">
                        <ClientBadge tone="amber" variant="filled">
                            {item.category_name}
                        </ClientBadge>
                        {item.is_breaking && (
                            <ClientBadge tone="red" variant="filled">
                                Tin mới
                            </ClientBadge>
                        )}
                    </div>
                </div>

                <div className="flex flex-1 flex-col p-4 sm:p-5">
                    <div className="mb-2 flex items-center justify-between gap-2 text-xs text-stone-500">
                        <span>{item.published_at}</span>
                        <span className="truncate">{item.author_name}</span>
                    </div>

                    <h3 className="line-clamp-2 text-base font-bold text-stone-900 transition-colors group-hover:text-amber-800">
                        {item.title}
                    </h3>

                    <p className="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-stone-600">
                        {item.summary}
                    </p>

                    <div className="mt-4 flex items-center justify-between border-t border-stone-100 pt-3 text-xs text-stone-500">
                        <div className="flex items-center gap-3">
                            <span className="inline-flex items-center gap-1">
                                <Icon name="eye" size={14} />
                                {item.view_count.toLocaleString('vi-VN')}
                            </span>
                            <span className="inline-flex items-center gap-1">
                                <Icon name="messageCircle" size={14} />
                                {item.comment_count}
                            </span>
                            <span className="inline-flex items-center gap-1">
                                <Icon name="heart" size={14} />
                                {item.like_count}
                            </span>
                        </div>
                        <span className="font-semibold text-amber-800">
                            Đọc tiếp →
                        </span>
                    </div>
                </div>
            </ClientCard>
        </button>
    );
}
