import { MantineProvider } from '@mantine/core';
import { fireEvent, render, screen } from '@testing-library/react';
import type { ReactNode } from 'react';
import { beforeEach, describe, expect, it, vi } from 'vitest';

const routerMock = vi.hoisted(() => ({
    visit: vi.fn(),
    prefetch: vi.fn(),
    get: vi.fn(),
    on: vi.fn(() => vi.fn()),
}));

const pagePropsMock = vi.hoisted(() => ({
    current: {
        locale: 'vi',
        translations: {
            actions: {
                create: 'Thêm mới',
            },
        },
        admin: {
            user: {
                id: 1,
                is_superadmin: false,
                roles: ['editor'],
                permissions: ['news.create'],
            },
            abilities: {
                resource: 'temple-news',
                routeAction: 'index',
                isListing: true,
                canCreate: true,
                canRead: true,
                canUpdate: true,
                canDelete: false,
            },
        },
    },
}));

vi.mock('@inertiajs/react', () => ({
    usePage: () => ({ props: pagePropsMock.current }),
    router: routerMock,
}));

import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import DataTableToolbar from '@/shared/ui/data-display/DataTableToolbar';
import AppErrorBoundary from '@/shared/ui/feedback/AppErrorBoundary';
import SkipToContent from '@/shared/ui/navigation/SkipToContent';

function renderWithMantine(ui: ReactNode) {
    return render(<MantineProvider>{ui}</MantineProvider>);
}

function ThrowingWidget(): ReactNode {
    throw new Error('Simulated render crash');
}

describe('Shared UI accessibility, permission-aware controls & resilience', () => {
    beforeEach(() => {
        vi.clearAllMocks();
        pagePropsMock.current.admin.abilities.canCreate = true;
    });

    it('renders WCAG 2.2 AA SkipToContent link targeting main landmark', () => {
        render(<SkipToContent targetId="main-content" label="Bỏ qua điều hướng" />);
        const link = screen.getByRole('link', { name: 'Bỏ qua điều hướng' });
        expect(link).toHaveAttribute('href', '#main-content');
    });

    it('renders DataTableToolbar without stealing focus and triggers search/reset handlers', () => {
        const onChange = vi.fn();
        const onSearch = vi.fn();
        const onClearFilters = vi.fn();

        renderWithMantine(
            <DataTableToolbar
                search={{
                    value: 'Pháp hội',
                    label: 'Tìm kiếm',
                    placeholder: 'Nhập từ khóa...',
                    buttonLabel: 'Tìm',
                    onChange,
                    onSearch,
                }}
                hasActiveFilters
                clearFiltersLabel="Đặt lại bộ lọc"
                onClearFilters={onClearFilters}
                columnsToggle={[]}
                onToggleColumn={vi.fn()}
                onResetColumns={vi.fn()}
                fetching={false}
            />,
        );

        const searchInput = screen.getByLabelText('Tìm kiếm');
        expect(document.activeElement).not.toBe(searchInput);

        fireEvent.change(searchInput, { target: { value: 'Khóa tu' } });
        expect(onChange).toHaveBeenCalledWith('Khóa tu');

        fireEvent.submit(screen.getByRole('search'));
        expect(onSearch).toHaveBeenCalledTimes(1);

        fireEvent.click(screen.getByRole('button', { name: 'Đặt lại bộ lọc' }));
        expect(onClearFilters).toHaveBeenCalledTimes(1);
    });

    it('enforces permission-aware visibility and hover prefetching in AdminCreateButton', () => {
        const { rerender } = renderWithMantine(
            <AdminCreateButton href="/admin/temple-news/create" label="Tạo bài viết" />,
        );

        const button = screen.getByRole('button', { name: 'Tạo bài viết' });
        fireEvent.mouseEnter(button);
        expect(routerMock.prefetch).toHaveBeenCalledWith(
            '/admin/temple-news/create',
            {},
            { cacheFor: '30s' },
        );

        fireEvent.click(button);
        expect(routerMock.visit).toHaveBeenCalledWith('/admin/temple-news/create');

        // Revoke canCreate permission -> button must not render
        pagePropsMock.current.admin.abilities.canCreate = false;
        rerender(
            <MantineProvider>
                <AdminCreateButton href="/admin/temple-news/create" label="Tạo bài viết" />
            </MantineProvider>,
        );
        expect(
            screen.queryByRole('button', { name: 'Tạo bài viết' }),
        ).toBeNull();
    });

    it('catches rendering crashes inside AppErrorBoundary with custom fallback', () => {
        const spy = vi.spyOn(console, 'error').mockImplementation(() => {});
        const onError = vi.fn();

        render(
            <AppErrorBoundary
                fallback={<div role="alert">Đã xảy ra sự cố giao diện</div>}
                onError={onError}
            >
                <ThrowingWidget />
            </AppErrorBoundary>,
        );

        expect(screen.getByRole('alert')).toHaveTextContent(
            'Đã xảy ra sự cố giao diện',
        );
        expect(onError).toHaveBeenCalledTimes(1);
        spy.mockRestore();
    });
});
