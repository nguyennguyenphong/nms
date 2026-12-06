/* eslint-disable react-hooks/incompatible-library */

import { useVirtualizer } from '@tanstack/react-virtual';
import { useRef, type ReactNode } from 'react';

interface VirtualizedListProps<Item> {
    items: Item[];
    renderItem: (item: Item, index: number) => ReactNode;
    getItemKey?: (item: Item, index: number) => string | number;
    ariaLabel: string;
    height?: number;
    estimateSize?: number;
    overscan?: number;
}

export default function VirtualizedList<Item>({
    items,
    renderItem,
    getItemKey,
    ariaLabel,
    height = 480,
    estimateSize = 56,
    overscan = 5,
}: VirtualizedListProps<Item>) {
    const scrollElementRef = useRef<HTMLDivElement>(null);
    const virtualizer = useVirtualizer({
        count: items.length,
        getScrollElement: () => scrollElementRef.current,
        estimateSize: () => estimateSize,
        overscan,
    });

    return (
        <div
            ref={scrollElementRef}
            role="list"
            aria-label={ariaLabel}
            className="overflow-auto"
            style={{ height, contain: 'strict' }}
        >
            <div
                style={{
                    height: virtualizer.getTotalSize(),
                    position: 'relative',
                    width: '100%',
                }}
            >
                {virtualizer.getVirtualItems().map((virtualItem) => {
                    const item = items[virtualItem.index];

                    if (item === undefined) {
                        return null;
                    }

                    return (
                        <div
                            key={getItemKey?.(item, virtualItem.index) ?? virtualItem.key}
                            ref={virtualizer.measureElement}
                            data-index={virtualItem.index}
                            role="listitem"
                            className="absolute left-0 top-0 w-full"
                            style={{
                                transform: `translateY(${virtualItem.start}px)`,
                                minHeight: virtualItem.size,
                            }}
                        >
                            {renderItem(item, virtualItem.index)}
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
