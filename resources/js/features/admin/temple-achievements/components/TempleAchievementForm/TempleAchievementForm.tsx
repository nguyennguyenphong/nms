import { lazy } from "react";

import { useTempleAchievementForm } from "@/features/admin/temple-achievements/components/TempleAchievementForm/hooks/useTempleAchievementForm";
import type { TempleAchievementFormProps } from "@/features/admin/temple-achievements/components/TempleAchievementForm/types";
import { useTranslation } from "@/shared/i18n";
import { AppStack, LazySection } from "@/shared/ui";
import AppActions from "@/shared/ui/actions/AppActions";

const AchievementInformationSection = lazy(
    () =>
        import("@/features/admin/temple-achievements/components/TempleAchievementForm/components/AchievementInformationSection"),
);

const AchievementConfigurationSection = lazy(
    () =>
        import("@/features/admin/temple-achievements/components/TempleAchievementForm/components/AchievementConfigurationSection"),
);

export default function TempleAchievementForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = "post",
}: TempleAchievementFormProps) {
    const { t } = useTranslation();
    const { data, setData, processing, errors, handleSubmit } =
        useTempleAchievementForm({ item, actionUrl, method });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <LazySection height={280}>
                    <AchievementInformationSection
                        data={data}
                        errors={errors}
                        onChange={setData}
                    />
                </LazySection>

                <LazySection height={160}>
                    <AchievementConfigurationSection
                        data={data}
                        errors={errors}
                        onChange={setData}
                    />
                </LazySection>

                <AppActions
                    back={{ href: cancelUrl, label: t("actions.backToList") }}
                    save={{ loading: processing, label: t("actions.save") }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                show: true,
                                href: deleteConfirmationUrl,
                                label: t("actions.delete"),
                            }
                            : false
                    }
                    scrollTopLabel={t("actions.scrollToTop")}
                />
            </AppStack>
        </form>
    );
}
