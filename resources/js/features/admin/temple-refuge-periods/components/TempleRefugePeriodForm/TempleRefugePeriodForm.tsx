import {
    PeriodInformationSection,
    PeriodScheduleSection,
    PeriodStatusSection,
} from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/components';
import { useTempleRefugePeriodForm } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/hooks/useTempleRefugePeriodForm';
import type { TempleRefugePeriodFormProps } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack, LazySection } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleRefugePeriodForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleRefugePeriodFormProps) {
    const { t } = useTranslation();
    const { data, setData, errors, processing, handleSubmit } =
        useTempleRefugePeriodForm({
            item,
            actionUrl,
            method,
        });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack gap="md">
                <LazySection height={260}>
                    <PeriodInformationSection
                        data={data}
                        errors={errors}
                        onChange={setData}
                    />
                </LazySection>

                <LazySection height={220}>
                    <PeriodScheduleSection
                        data={data}
                        errors={errors}
                        onChange={setData}
                    />
                </LazySection>

                <LazySection height={140}>
                    <PeriodStatusSection
                        data={data}
                        errors={errors}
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
