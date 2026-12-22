import { lazy } from 'react';

import { useTempleTagForm } from '@/features/admin/temple-tags/components/TempleTagForm/hooks/useTempleTagForm';
import type { TempleTagFormProps } from '@/features/admin/temple-tags/components/TempleTagForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack, LazySection } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

const TempleTagInformationSection = lazy(
    () =>
        import(
            '@/features/admin/temple-tags/components/TempleTagForm/components/TempleTagInformationSection'
        ),
);

export default function TempleTagForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleTagFormProps) {
    const { t } = useTranslation();
    const { data, setData, processing, errors, handleSubmit } = useTempleTagForm(
        {
            item,
            actionUrl,
            method,
        },
    );

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <LazySection height={220}>
                    <TempleTagInformationSection
                        data={data}
                        errors={errors}
                        usageCount={item?.usage_count ?? 0}
                        onChange={setData}
                    />
                </LazySection>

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
            </AppStack>
        </form>
    );
}
