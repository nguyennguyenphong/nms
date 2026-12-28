import clsx from 'clsx';
import type { ButtonHTMLAttributes, ReactNode } from 'react';

export type ClientTone = 'amber' | 'teal' | 'red' | 'stone' | 'blue';

const BADGE_TONES: Record<ClientTone, Record<'light' | 'filled' | 'outline', string>> = {
    amber: {
        light: 'bg-[#7c2d12]/10 text-[#7c2d12] ring-1 ring-[#7c2d12]/20',
        filled: 'bg-[#7c2d12] text-white',
        outline: 'border border-[#7c2d12]/35 text-[#7c2d12] bg-white',
    },
    teal: {
        light: 'bg-teal-50 text-teal-800 ring-1 ring-teal-200/80',
        filled: 'bg-teal-700 text-white',
        outline: 'border border-teal-300 text-teal-800 bg-white',
    },
    red: {
        light: 'bg-red-50 text-red-800 ring-1 ring-red-200/80',
        filled: 'bg-red-600 text-white',
        outline: 'border border-red-300 text-red-800 bg-white',
    },
    stone: {
        light: 'bg-stone-100 text-stone-700 ring-1 ring-stone-200/80',
        filled: 'bg-stone-800 text-white',
        outline: 'border border-stone-300 text-stone-700 bg-white',
    },
    blue: {
        light: 'bg-sky-50 text-sky-800 ring-1 ring-sky-200/80',
        filled: 'bg-sky-700 text-white',
        outline: 'border border-sky-300 text-sky-800 bg-white',
    },
};

export function ClientBadge({
    children,
    tone = 'amber',
    variant = 'light',
    className,
}: {
    children: ReactNode;
    tone?: ClientTone;
    variant?: 'light' | 'filled' | 'outline';
    className?: string;
}) {
    return (
        <span
            className={clsx(
                'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap',
                BADGE_TONES[tone][variant],
                className,
            )}
        >
            {children}
        </span>
    );
}

const BUTTON_VARIANTS: Record<
    'primary' | 'soft' | 'outline' | 'ghost' | 'white',
    string
> = {
    primary:
        'bg-[#7c2d12] text-white shadow-xs hover:bg-[#66240e] active:bg-[#521c0a] focus-visible:ring-2 focus-visible:ring-[#7c2d12]/40',
    soft: 'bg-[#7c2d12] text-white shadow-xs hover:bg-[#66240e] active:bg-[#521c0a] focus-visible:ring-2 focus-visible:ring-[#7c2d12]/40',
    outline:
        'border border-[#7c2d12] bg-white text-[#7c2d12] hover:bg-[#7c2d12] hover:text-white active:bg-[#66240e]',
    ghost: 'text-[#7c2d12] hover:bg-[#7c2d12]/10',
    white: 'bg-[#7c2d12] text-white ring-1 ring-amber-200/70 shadow-xs hover:bg-[#66240e]',
};

const BUTTON_SIZES: Record<'xs' | 'sm' | 'md', string> = {
    xs: 'px-2.5 py-1.5 text-xs rounded-lg',
    sm: 'px-3.5 py-2 text-sm rounded-xl',
    md: 'px-5 py-2.5 text-sm rounded-xl',
};

export interface ClientButtonProps
    extends ButtonHTMLAttributes<HTMLButtonElement> {
    variant?: 'primary' | 'soft' | 'outline' | 'ghost' | 'white';
    size?: 'xs' | 'sm' | 'md';
    fullWidth?: boolean;
    loading?: boolean;
    leftIcon?: ReactNode;
    rightIcon?: ReactNode;
}

export function ClientButton({
    children,
    variant = 'primary',
    size = 'sm',
    fullWidth = false,
    loading = false,
    disabled = false,
    leftIcon,
    rightIcon,
    type = 'button',
    className,
    ...props
}: ClientButtonProps) {
    return (
        <button
            type={type}
            disabled={disabled || loading}
            aria-busy={loading || undefined}
            className={clsx(
                'inline-flex cursor-pointer items-center justify-center gap-2 font-semibold transition-all duration-150 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50',
                BUTTON_VARIANTS[variant],
                BUTTON_SIZES[size],
                fullWidth && 'w-full',
                className,
            )}
            {...props}
        >
            {loading ? (
                <span
                    aria-hidden="true"
                    className="h-3.5 w-3.5 animate-spin rounded-full border-2 border-current border-t-transparent"
                />
            ) : (
                leftIcon
            )}
            <span>{children}</span>
            {rightIcon}
        </button>
    );
}

export function ClientAvatar({
    src,
    label,
    size = 40,
    children,
    className,
}: {
    src?: string | null;
    label?: string;
    size?: number;
    children?: ReactNode;
    className?: string;
}) {
    const dimension = { width: size, height: size };

    if (src) {
        return (
            <img
                src={src}
                alt={label ?? 'Avatar'}
                width={size}
                height={size}
                loading="lazy"
                decoding="async"
                style={dimension}
                className={clsx(
                    'shrink-0 rounded-full object-cover ring-1 ring-amber-200',
                    className,
                )}
            />
        );
    }

    return (
        <span
            style={dimension}
            aria-label={label}
            className={clsx(
                'inline-flex shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-900 ring-1 ring-amber-200',
                className,
            )}
        >
            {children}
        </span>
    );
}

export function ClientProgress({
    value,
    tone = 'amber',
    className,
}: {
    value: number;
    tone?: 'amber' | 'teal' | 'orange';
    className?: string;
}) {
    const clamped = Math.max(0, Math.min(100, value));
    const fillClass =
        tone === 'teal'
            ? 'bg-teal-600'
            : tone === 'orange'
              ? 'bg-orange-500'
              : 'bg-amber-600';

    return (
        <div
            role="progressbar"
            aria-valuenow={clamped}
            aria-valuemin={0}
            aria-valuemax={100}
            className={clsx(
                'h-2 w-full overflow-hidden rounded-full bg-stone-100',
                className,
            )}
        >
            <div
                style={{ width: `${clamped}%` }}
                className={clsx(
                    'h-full rounded-full transition-all duration-300',
                    fillClass,
                )}
            />
        </div>
    );
}

export function ClientDivider({ className }: { className?: string }) {
    return <hr className={clsx('border-t border-stone-200/80', className)} />;
}

export function ClientCard({
    children,
    className,
    padding = 'md',
}: {
    children: ReactNode;
    className?: string;
    padding?: 'none' | 'sm' | 'md' | 'lg';
}) {
    const padClass =
        padding === 'none'
            ? ''
            : padding === 'sm'
              ? 'p-3.5'
              : padding === 'lg'
                ? 'p-6'
                : 'p-4 sm:p-5';

    return (
        <div
            className={clsx(
                'rounded-2xl border border-stone-200/85 bg-white shadow-2xs',
                padClass,
                className,
            )}
        >
            {children}
        </div>
    );
}

export function ClientSkeleton({
    className = 'h-48 w-full',
}: {
    className?: string;
}) {
    return (
        <div
            aria-hidden="true"
            className={clsx(
                'animate-pulse rounded-2xl bg-stone-200/70',
                className,
            )}
        />
    );
}

export function ClientLotusEmblem({
    className = 'h-7 w-7 text-amber-700',
}: {
    className?: string;
}) {
    return (
        <svg
            viewBox="0 0 64 64"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            className={className}
            aria-hidden="true"
        >
            <path
                d="M32 10C27 18 25 27 25 35C25 40.5 28 45 32 47C36 45 39 40.5 39 35C39 27 37 18 32 10Z"
                fill="currentColor"
                fillOpacity="0.22"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinejoin="round"
            />
            <path
                d="M25 36C18.5 32.5 14 25.5 13 18C18.5 20.5 22.8 25 25 31"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
            <path
                d="M39 36C45.5 32.5 50 25.5 51 18C45.5 20.5 41.2 25 39 31"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
            <path
                d="M22 44C14.5 42.5 9 37 7 30C13 30.5 18.5 33.5 22 39"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
            <path
                d="M42 44C49.5 42.5 55 37 57 30C51 30.5 45.5 33.5 42 39"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
            <path
                d="M14 50C20 53 26 54.5 32 54.5C38 54.5 44 53 50 50"
                stroke="currentColor"
                strokeWidth="2.2"
                strokeLinecap="round"
            />
        </svg>
    );
}
