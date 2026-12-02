
import {
    Tooltip,
    type TooltipProps,
} from '@mantine/core';

export type AppTooltipProps = TooltipProps;

export default function AppTooltip({
    children,
    label,
    position = 'top',
    offset = 8,
    radius = 'sm',
    openDelay = 100,
    closeDelay = 0,
    withArrow = true,
    withinPortal = true,
    events = {
        hover: true,
        focus: true,
        touch: false,
    },
    ...props
}: AppTooltipProps) {
    return (
        <Tooltip
            label={label}
            position={position}
            offset={offset}
            radius={radius}
            openDelay={openDelay}
            closeDelay={closeDelay}
            withArrow={withArrow}
            withinPortal={withinPortal}
            events={events}
            {...props}
        >
            {children}
        </Tooltip>
    );
}
