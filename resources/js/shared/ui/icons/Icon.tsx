import { iconMap } from '@/shared/ui/icons/mapping';
import type { IconProps } from '@/shared/ui/icons/types';

export const Icon = ({
    name,
    size = 20,
    stroke = 2,
    ...props
}: IconProps) => {
    const IconComponent = iconMap[name];

    if (!IconComponent) {
        return null;
    }

    return (
        <IconComponent
            size={size}
            stroke={stroke}
            aria-hidden={props['aria-label'] ? undefined : true}
            {...props}
        />
    );
};

Icon.displayName = 'Icon';
