import { router } from '@inertiajs/react';
import { Paper, Group } from '@mantine/core';
import type { ButtonProps } from '@mantine/core';
import { useEffect, useRef, useState, type ReactNode } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';
import { useAdminPermissions } from '@/shared/hooks/useAdminPermissions';
import { Icon } from '@/shared/ui/icons/Icon';
import Tooltip from '@/shared/ui/overlays/Tooltip';
import { useTranslation } from "@/shared/i18n";

export interface AppActionItemConfig {
    show?: boolean;
    label?: string;
    onClick?: () => void;
    href?: string;
    disabled?: boolean;
    loading?: boolean;
    color?: ButtonProps['color'];
    variant?: ButtonProps['variant'];
    type?: 'button' | 'submit' | 'reset';
    form?: string;
}

export interface AppActionsProps {
    back?: boolean | AppActionItemConfig;
    save?: boolean | AppActionItemConfig;
    delete?: boolean | AppActionItemConfig;
    exportPdf?: boolean | AppActionItemConfig;
    reference?: boolean | AppActionItemConfig;
    scrollTop?: boolean | AppActionItemConfig;
    scrollTopLabel?: string;
    position?: 'sticky' | 'fixed' | 'static';
    extraLeftActions?: ReactNode;
    extraRightActions?: ReactNode;
    className?: string;
}

function normalizeAction(
    prop: boolean | AppActionItemConfig | undefined,
    defaultShow: boolean,
): AppActionItemConfig & { show: boolean } {
    if (prop === undefined) {
        return { show: defaultShow };
    }
    if (typeof prop === 'boolean') {
        return { show: prop };
    }
    return {
        ...prop,
        show: prop.show ?? true,
    };
}

export default function AppActions({
    back,
    save,
    delete: deleteAction,
    exportPdf,
    reference,
    scrollTop,
    position = 'fixed',
    scrollTopLabel,
    extraLeftActions,
    extraRightActions,
    className = '',
}: AppActionsProps) {
    const { t } = useTranslation();
    const { abilities, canCreate, canUpdate, canDelete } = useAdminPermissions();
    const isRestrictedModule = abilities.resource !== null;
    const isCreateRoute = abilities.routeAction === 'create';
    const isDeleteRoute = abilities.routeAction === 'delete';
    const canSaveCurrentForm = !isRestrictedModule || (isCreateRoute ? canCreate : canUpdate);
    const canDeleteCurrentRecord = !isRestrictedModule || canDelete;
    const isReadOnlyDetailForm = isRestrictedModule && !isCreateRoute && !isDeleteRoute && !canUpdate;

    const resolvedScrollTopLabel = scrollTopLabel ?? t('actions.scrollToTop');
    const barRef = useRef<HTMLElement | null>(null);
    const [spacerHeight, setSpacerHeight] = useState(0);

    const backConfig = normalizeAction(back, true);
    const rawSaveConfig = normalizeAction(save, true);
    const saveConfig = {
        ...rawSaveConfig,
        show: rawSaveConfig.show && canSaveCurrentForm,
    };
    const rawDeleteConfig = normalizeAction(deleteAction, false);
    const deleteConfig = {
        ...rawDeleteConfig,
        show: rawDeleteConfig.show && canDeleteCurrentRecord,
    };
    const exportPdfConfig = normalizeAction(exportPdf, false);
    const referenceConfig = normalizeAction(reference, false);
    const scrollTopConfig = normalizeAction(scrollTop, true);

    useEffect(() => {
        if (!isReadOnlyDetailForm) {
            return;
        }

        const formElement = barRef.current?.closest('form');
        if (!formElement) {
            return;
        }

        const preventUnauthorizedSubmit = (event: Event) => {
            event.preventDefault();
            event.stopPropagation();
        };

        formElement.addEventListener('submit', preventUnauthorizedSubmit, true);

        const controls = formElement.querySelectorAll<
            HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement | HTMLButtonElement
        >('input, textarea, select, button');

        controls.forEach((control) => {
            if (barRef.current?.contains(control)) {
                return;
            }
            control.disabled = true;
        });

        return () => {
            formElement.removeEventListener('submit', preventUnauthorizedSubmit, true);
        };
    }, [isReadOnlyDetailForm]);

    useEffect(() => {
        if (position !== 'fixed') {
            return;
        }

        const element = barRef.current;
        if (!element) {
            return;
        }

        const updateHeight = () => {
            setSpacerHeight(Math.ceil(element.getBoundingClientRect().height));
        };

        if (typeof ResizeObserver === 'undefined') {
            const rafId = window.requestAnimationFrame(updateHeight);
            window.addEventListener('resize', updateHeight);
            return () => {
                window.cancelAnimationFrame(rafId);
                window.removeEventListener('resize', updateHeight);
            };
        }

        const observer = new ResizeObserver(updateHeight);
        observer.observe(element);

        return () => observer.disconnect();
    }, [position]);
    const hasAnyAction =
        backConfig.show ||
        saveConfig.show ||
        deleteConfig.show ||
        exportPdfConfig.show ||
        referenceConfig.show ||
        scrollTopConfig.show ||
        Boolean(extraLeftActions) ||
        Boolean(extraRightActions);

    if (!hasAnyAction) {
        return null;
    }

    const positionClass =
        position === 'fixed'
            ? 'fixed right-0 z-40 border-x-0 border-b-0'
            : position === 'sticky'
                ? 'sticky bottom-0 z-30'
                : '';

    const positionStyle =
        position === 'fixed'
            ? {
                left: 'var(--app-shell-navbar-offset, 0px)',
                bottom: 'var(--app-shell-footer-offset, 0px)',
            }
            : undefined;

    const handleNavigateOrClick = (config: AppActionItemConfig, fallback?: () => void) => {
        if (config.onClick) {
            config.onClick();
            return;
        }
        if (config.href) {
            router.visit(config.href);
            return;
        }
        fallback?.();
    };

    const handleScrollToTop = () => {
        if (scrollTopConfig.onClick) {
            scrollTopConfig.onClick();
            return;
        }
        const prefersReducedMotion =
            typeof window !== 'undefined' &&
            window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: 0,
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });
    };

    return (
        <>
            {position === 'fixed' && spacerHeight > 0 && (
                <div aria-hidden="true" style={{ height: spacerHeight }} />
            )}

            <Paper
                ref={barRef}
                component="footer"
                role="region"
                aria-label={t('actions.appAction')}
                radius={position === 'fixed' ? 0 : 'md'}
                px={{ base: 'sm', sm: 'lg' }}
                py={{ base: 'xs', sm: 'sm' }}
                shadow="sm"
                style={positionStyle}
                className={`${positionClass} border-t border-slate-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 dark:bg-dark-7/95 ${className}`.trim()}
            >
                <div className="flex flex-wrap items-center justify-between gap-2 sm:gap-3">
                    <Group gap="xs" wrap="wrap">
                    {backConfig.show && (
                        <AppButton
                            type={backConfig.type ?? 'button'}
                            variant={backConfig.variant ?? 'default'}
                            color={backConfig.color}
                            disabled={backConfig.disabled}
                            loading={backConfig.loading}
                            leftSection={<Icon name="arrowLeft" size={16} />}
                            onClick={() => handleNavigateOrClick(backConfig, () => window.history.back())}
                        >
                            {backConfig.label}
                        </AppButton>
                    )}

                    {saveConfig.show && (
                        <AppButton
                            type={saveConfig.type ?? 'submit'}
                            form={saveConfig.form}
                            variant={saveConfig.variant ?? 'filled'}
                            color={saveConfig.color}
                            disabled={saveConfig.disabled}
                            loading={saveConfig.loading}
                            rightSection={<Icon name="send" size={16} />}
                            onClick={saveConfig.onClick}
                        >
                            {saveConfig.label}
                        </AppButton>
                    )}

                    {deleteConfig.show && (
                        <AppButton
                            type={deleteConfig.type ?? 'button'}
                            variant={deleteConfig.variant ?? 'light'}
                            color={deleteConfig.color ?? 'red'}
                            disabled={deleteConfig.disabled}
                            loading={deleteConfig.loading}
                            leftSection={<Icon name="trash" size={16} />}
                            onClick={() => handleNavigateOrClick(deleteConfig)}
                        >
                            {deleteConfig.label}
                        </AppButton>
                    )}

                    {exportPdfConfig.show && (
                        <AppButton
                            type={exportPdfConfig.type ?? 'button'}
                            variant={exportPdfConfig.variant ?? 'light'}
                            color={exportPdfConfig.color ?? 'teal'}
                            disabled={exportPdfConfig.disabled}
                            loading={exportPdfConfig.loading}
                            leftSection={<Icon name="fileText" size={16} />}
                            onClick={() => {
                                if (exportPdfConfig.onClick) {
                                    exportPdfConfig.onClick();
                                    return;
                                }
                                if (exportPdfConfig.href) {
                                    window.open(
                                        exportPdfConfig.href,
                                        '_blank',
                                        'noopener,noreferrer',
                                    );
                                }
                            }}
                        >
                            {exportPdfConfig.label}
                        </AppButton>
                    )}

                    {referenceConfig.show && (
                        <AppButton
                            type={referenceConfig.type ?? 'button'}
                            variant={referenceConfig.variant ?? 'light'}
                            color={referenceConfig.color ?? 'gray'}
                            disabled={referenceConfig.disabled}
                            loading={referenceConfig.loading}
                            leftSection={<Icon name="link" size={16} />}
                            onClick={() => handleNavigateOrClick(referenceConfig)}
                        >
                            {referenceConfig.label}
                        </AppButton>
                    )}

                    {extraLeftActions}
                </Group>

                <Group gap="sm" wrap="wrap">
                    {extraRightActions}

                    {scrollTopConfig.show && (
                        <Tooltip label={scrollTopConfig.label ?? resolvedScrollTopLabel} withArrow>
                            <AppButton
                                type="button"
                                variant={scrollTopConfig.variant ?? 'subtle'}
                                color={scrollTopConfig.color ?? 'gray'}
                                disabled={scrollTopConfig.disabled}
                                aria-label={scrollTopConfig.label ?? resolvedScrollTopLabel}
                                leftSection={<Icon name="arrowUp" size={16} />}
                                onClick={handleScrollToTop}
                            >
                                {scrollTopConfig.label ?? resolvedScrollTopLabel}
                            </AppButton>
                        </Tooltip>
                    )}
                </Group>
            </div>
        </Paper>
        </>
    );
}
