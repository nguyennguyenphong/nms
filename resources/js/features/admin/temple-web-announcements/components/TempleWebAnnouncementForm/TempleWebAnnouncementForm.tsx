import {
    AnnouncementBasicSection,
    AnnouncementMobileSection,
    AnnouncementScheduleSection,
    AnnouncementTargetingSection,
} from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/components';
import { useTempleWebAnnouncementForm } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/hooks';
import type { TempleWebAnnouncementFormProps } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppButton, AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';
import { Icon } from '@/shared/ui/icons/Icon';

export default function TempleWebAnnouncementForm({
    item,
    announcementTypeOptions,
    displayChannelOptions,
    audienceTypeOptions,
    priorityOptions,
    statusOptions,
    roleOptions,
    userOptions,
    actionUrl,
    cancelUrl,
    audienceOptionsUrl,
    dispatchUrl,
    deleteConfirmationUrl,
    method = 'post',
}: TempleWebAnnouncementFormProps) {
    const { t } = useTranslation();
    const {
        data,
        setData,
        processing,
        errors,
        dispatching,
        handleSubmit,
        handleDispatchNow,
    } = useTempleWebAnnouncementForm({
        item,
        actionUrl,
        dispatchUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack gap="md">
                <AnnouncementBasicSection
                    data={data}
                    errors={errors}
                    announcementTypeOptions={announcementTypeOptions}
                    priorityOptions={priorityOptions}
                    onChange={setData}
                />

                <AnnouncementTargetingSection
                    data={data}
                    errors={errors}
                    audienceTypeOptions={audienceTypeOptions}
                    displayChannelOptions={displayChannelOptions}
                    roleOptions={roleOptions}
                    userOptions={userOptions}
                    audienceOptionsUrl={audienceOptionsUrl}
                    onChange={setData}
                />

                <AnnouncementScheduleSection
                    data={data}
                    errors={errors}
                    statusOptions={statusOptions}
                    onChange={setData}
                />

                <AnnouncementMobileSection
                    data={data}
                    errors={errors}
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
                    extraRightActions={
                        item && item.status === 'published' && dispatchUrl ? (
                            <AppButton
                                color="teal"
                                variant="light"
                                leftSection={<Icon name="send" size={16} />}
                                loading={dispatching}
                                onClick={handleDispatchNow}
                            >
                                {t('templeWebAnnouncements.dispatchNowButton')}
                            </AppButton>
                        ) : undefined
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
