import { describe, expect, it } from 'vitest';

import {
    isSafeInternalPath,
    isSafeUrl,
    sanitizeUrl,
} from '@/shared/security/safeUrl';

describe('safeUrl security utilities', () => {
    it('accepts safe relative paths and allowlisted protocols', () => {
        expect(isSafeUrl('/admin/temple-news')).toBe(true);
        expect(isSafeUrl('#main-content')).toBe(true);
        expect(isSafeUrl('https://example.org/news')).toBe(true);
        expect(isSafeUrl('mailto:info@example.org')).toBe(true);
        expect(isSafeUrl('tel:+84901234567')).toBe(true);
    });

    it('rejects dangerous schemes and protocol-relative open redirects', () => {
        expect(isSafeUrl('javascript:alert(1)')).toBe(false);
        expect(isSafeUrl('data:text/html,<script>alert(1)</script>')).toBe(false);
        expect(isSafeUrl('vbscript:msgbox(1)')).toBe(false);
        expect(isSafeUrl('//attacker.example/phish')).toBe(false);
        expect(isSafeUrl('')).toBe(false);
        expect(isSafeUrl(null)).toBe(false);
    });

    it('validates internal paths and sanitizes fallback URLs', () => {
        expect(isSafeInternalPath('/tin-tuc/khoa-tu')).toBe(true);
        expect(isSafeInternalPath('//attacker.example')).toBe(false);
        expect(isSafeInternalPath('https://example.org')).toBe(false);
        expect(sanitizeUrl('javascript:void(0)', '/')).toBe('/');
        expect(sanitizeUrl(' /lien-he ')).toBe('/lien-he');
    });
});
