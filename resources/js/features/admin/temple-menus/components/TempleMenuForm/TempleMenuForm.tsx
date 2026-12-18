import { Stack } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

import {
    MenuHierarchySection,
    MenuInformationSection,
} from '@/features/admin/temple-menus/components/TempleMenuForm/components';
import { useTempleMenuForm } from '@/features/admin/temple-menus/components/TempleMenuForm/hooks';
import type { TempleMenuFormProps } from '@/features/admin/temple-menus/components/TempleMenuForm/types';

export default function TempleMenuForm({
    item,
    guardOptions,
    visibilityOptions,
    typeOptions,
    targetOptions,
    parentOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleMenuFormProps) {
    const { t } = useTranslation();
    const { data, setData, processing, errors, handleSubmit } = useTempleMenuForm({
        item,
        actionUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit}>
            <Stack gap="md">
                <MenuInformationSection
                    data={data}
                    errors={errors}
                    onChange={setData}
                />

                <MenuHierarchySection
                    data={data}
                    errors={errors}
                    guardOptions={guardOptions}
                    visibilityOptions={visibilityOptions}
                    typeOptions={typeOptions}
                    targetOptions={targetOptions}
                    parentOptions={parentOptions}
                    onChange={setData}
                />

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                    show: true,
                                    href: deleteConfirmationUrl,
                                    label: t('actions.delete'),
                            }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
