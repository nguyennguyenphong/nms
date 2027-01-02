import {
    FaqBasicSection,
    FaqConfigSection,
} from '@/features/admin/faqs/components/FaqForm/components';
import { useFaqForm } from '@/features/admin/faqs/components/FaqForm/hooks';
import type { FaqFormProps } from '@/features/admin/faqs/components/FaqForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function FaqForm({
    item,
    categoryOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: FaqFormProps) {
    const { t } = useTranslation();
    const { data, setField, processing, errors, handleSubmit } = useFaqForm({
        item,
        actionUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <FaqBasicSection
                    item={item}
                    data={data}
                    errors={errors}
                    onChange={setField}
                />

                <FaqConfigSection
                    item={item}
                    data={data}
                    errors={errors}
                    categoryOptions={categoryOptions}
                    onChange={setField}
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
            </AppStack>
        </form>
    );
}
