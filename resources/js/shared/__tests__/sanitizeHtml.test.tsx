import { render } from '@testing-library/react';
import { describe, expect, it } from 'vitest';

import { applySafeHtml } from '@/shared/security/sanitizeHtml';
import SafeHtml from '@/shared/ui/data-display/SafeHtml';

describe('sanitizeHtml & SafeHtml', () => {
    it('strips script tags, inline event handlers, iframes, and unsafe URLs', () => {
        const container = document.createElement('div');
        applySafeHtml(
            container,
            `
            <p class="intro">Kính thông báo <strong>Phật sự</strong></p>
            <script>window.__xss = true;</script>
            <iframe src="https://evil.example"></iframe>
            <a href="javascript:alert(1)" onclick="evil()">Unsafe Link</a>
            <a href="https://chua.vn/tin-tuc" target="_blank">Safe Link</a>
            `,
        );

        expect(container.querySelector('script')).toBeNull();
        expect(container.querySelector('iframe')).toBeNull();
        expect(container.querySelector('strong')?.textContent).toBe('Phật sự');

        const anchors = container.querySelectorAll('a');
        expect(anchors).toHaveLength(2);
        expect(anchors[0]?.hasAttribute('href')).toBe(false);
        expect(anchors[0]?.hasAttribute('onclick')).toBe(false);
        expect(anchors[1]?.getAttribute('href')).toBe('https://chua.vn/tin-tuc');
        expect(anchors[1]?.getAttribute('rel')).toBe('noopener noreferrer');
    });

    it('renders and clears SafeHtml component safely', () => {
        const { container, rerender } = render(
            <SafeHtml
                className="prose"
                html="<p>Nam Mô Bổn Sư <em>Thích Ca</em></p><svg onload='alert(1)'></svg>"
            />,
        );

        expect(container.querySelector('em')?.textContent).toBe('Thích Ca');
        expect(container.querySelector('svg')).toBeNull();

        rerender(<SafeHtml className="prose" html="" />);
        expect(container.firstElementChild?.childNodes.length).toBe(0);
    });
});
