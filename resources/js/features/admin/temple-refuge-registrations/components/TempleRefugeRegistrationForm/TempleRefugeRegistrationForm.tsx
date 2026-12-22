import {
    RefugeApplicantSection,
    RefugeCeremonySection,
    RefugeStatusSection,
} from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/components';
import { useTempleRefugeRegistrationForm } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/hooks/useTempleRefugeRegistrationForm';
import type { TempleRefugeRegistrationFormProps } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack, LazySection } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleRefugeRegistrationForm({
    item,
    buddhistOptions,
    periodOptions,
    genderOptions,
    statusOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleRefugeRegistrationFormProps) {
    const { t } = useTranslation();
    const { data, setData, errors, processing, handleSubmit } =
        useTempleRefugeRegistrationForm({
            item,
            actionUrl,
            method,
        });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack gap="md">
                <LazySection height={280}>
                    <RefugeApplicantSection
                        data={data}
                        errors={errors}
                        buddhistOptions={buddhistOptions}
                        genderOptions={genderOptions}
                        onChange={setData}
                    />
                </LazySection>

                <LazySection height={240}>
                    <RefugeCeremonySection
                        data={data}
                        errors={errors}
                        periodOptions={periodOptions}
                        onChange={setData}
                    />
                </LazySection>

                <LazySection height={160}>
                    <RefugeStatusSection
                        data={data}
                        errors={errors}
                        statusOptions={statusOptions}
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
