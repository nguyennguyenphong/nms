import type { IconProps as TablerIconProps } from '@tabler/icons-react';
import type { iconMap } from '@/shared/ui/icons/mapping';

export type IconName = keyof typeof iconMap;

export interface IconProps extends TablerIconProps {
    name: IconName;
}
