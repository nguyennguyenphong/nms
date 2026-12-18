import type { SelectProps } from '@mantine/core';
import { memo, useMemo } from 'react';

import SelectField from '@/shared/ui/forms/SelectField';
import { Icon } from '@/shared/ui/icons/Icon';
import { iconMap } from '@/shared/ui/icons/mapping';
import type { IconName } from '@/shared/ui/icons/types';
import AppGroup from '@/shared/ui/layout/AppGroup';

interface IconSelectFieldProps
    extends Omit<SelectProps, 'data' | 'value' | 'onChange' | 'renderOption'> {
    value?: string | null;
    onChange: (value: string | null) => void;
}

function IconSelectFieldComponent({
    value,
    onChange,
    searchable = true,
    clearable = true,
    ...props
}: IconSelectFieldProps) {
    const options = useMemo(
        () =>
            (Object.keys(iconMap) as IconName[])
                .sort((a, b) => a.localeCompare(b))
                .map((key) => ({ value: key, label: key })),
        [],
    );

    const selectedIcon =
        value && value in iconMap ? (value as IconName) : undefined;

    return (
        <SelectField
            searchable={searchable}
            clearable={clearable}
            data={options}
            value={value || null}
            onChange={onChange}
            leftSection={selectedIcon ? <Icon name={selectedIcon} size={16} /> : undefined}
            renderOption={({ option }) => (
                <AppGroup gap="xs">
                    <Icon name={option.value as IconName} size={16} />
                    <span>{option.label}</span>
                </AppGroup>
            )}
            {...props}
        />
    );
}

export const IconSelectField = memo(IconSelectFieldComponent);
export default IconSelectField;
