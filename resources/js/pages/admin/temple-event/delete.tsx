import { useForm } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import { useState } from 'react';

import type {
    TempleEvent,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import { useTranslation } from "@/shared/i18n";

interface TempleEventDeleteProps {
    item: TempleEvent;
    urls: TempleEventUrls & { delete: string };
}

export default function TempleEventDelete({
    item,
    urls,
}: TempleEventDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeEvent() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t("pageHeader.deleteEventTitle", { name: item.title })}>
            <AppStack>
                <PageHeader
                    title={t("pageHeader.deleteEventTitle", { name: item.title })}
                    description={t("pageHeader.deleteEventDescription")}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.templeEvent"), href: urls.index },
                        { label: item.title },
                    ]}
                />

                <SectionCard>
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t("pageHeader.deleteEventTitle", { name: item.title })}
                    >
                        {t("pageHeader.deleteEventDescription", { name: item.title })}
                    </FeedbackAlert>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t("actions.cancel") }}
                    save={false}
                    delete={{
                        show: true,
                        label: t("actions.delete"),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                />
            </AppStack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t("overlay.modal.deleteTitle")}
                message={t("overlay.modal.deleteMessage", { name: item.title })}
                confirmLabel={t("actions.delete")}
                cancelLabel={t("actions.cancel")}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeEvent}
            />
        </AdminLayout>
    );
}
