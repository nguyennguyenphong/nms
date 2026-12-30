import { memo, useEffect, useRef } from 'react';

import { applySafeHtml } from '@/shared/security/sanitizeHtml';

interface SafeHtmlProps {
    html: string | null | undefined;
    className?: string;
}

function SafeHtmlComponent({ html, className }: SafeHtmlProps) {
    const containerRef = useRef<HTMLDivElement | null>(null);

    useEffect(() => {
        const el = containerRef.current;
        if (!el) {
            return;
        }
        applySafeHtml(el, html ?? '');
    }, [html]);

    return <div ref={containerRef} className={className} />;
}

export const SafeHtml = memo(SafeHtmlComponent);
export default SafeHtml;
