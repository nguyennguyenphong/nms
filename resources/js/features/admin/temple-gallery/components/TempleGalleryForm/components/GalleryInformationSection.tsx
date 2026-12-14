import { Badge, Grid, Stack } from "@mantine/core";

import type {
    TempleGalleryFormChange,
    TempleGalleryFormData,
} from "@/features/admin/temple-gallery/components/TempleGalleryForm/types";
import type { TempleGalleryCategoryOption } from "@/features/admin/temple-gallery/types";
import { useTranslation } from "@/shared/i18n";
import AppCombobox from "@/shared/ui/combobox/AppCombobox";
import DateField from "@/shared/ui/forms/DateField/DateField";
import TextareaField from "@/shared/ui/forms/TextareaField";
import TextField from "@/shared/ui/forms/TextField";
import TinyMCEEditor from "@/shared/ui/forms/TinyMCEEditor";
import SectionCard from "@/shared/ui/layout/SectionCard";

interface GalleryInformationSectionProps {
    value: TempleGalleryFormData;
    errors: Partial<Record<keyof TempleGalleryFormData, string>>;
    categories: TempleGalleryCategoryOption[];
    onChange: TempleGalleryFormChange;
    clearError: (key: keyof TempleGalleryFormData) => void;
}

export default function GalleryInformationSection({
    value,
    errors,
    categories,
    onChange,
    clearError,
}: GalleryInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t("cards.galleryInformation")}
            description={t("cards.galleryInformationDescription")}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <AppCombobox
                            label={t("input.labels.galleryCategory")}
                            placeholder={t(
                                "input.placeholders.galleryCategory",
                            )}
                            required
                            data={[...categories]
                                .sort((a, b) => {
                                    const aRootId = a.parent_id ?? a.id;
                                    const bRootId = b.parent_id ?? b.id;
                                    if (aRootId !== bRootId) {
                                        return aRootId - bRootId;
                                    }

                                    return (
                                        a.depth_level - b.depth_level ||
                                        a.id - b.id
                                    );
                                })
                                .map((cat) => {
                                    const levelLabel = t(
                                        "templeGalleryCategory.levelBadge",
                                        {
                                            level: cat.depth_level,
                                        },
                                    );
                                    const label =
                                        cat.depth_level > 1 && cat.parent_name
                                            ? `[${levelLabel}] ${cat.parent_name} › ${cat.gallery_category_name}`
                                            : `[${levelLabel}] ${cat.gallery_category_name}`;

                                    return {
                                        value: String(cat.id),
                                        label,
                                        description: cat.parent_name
                                            ? `${t("templeGalleryCategory.parentCategory")}: ${cat.parent_name}`
                                            : undefined,
                                        rightSection: (
                                            <Badge
                                                size="xs"
                                                variant="light"
                                                color={
                                                    cat.depth_level === 1
                                                        ? "blue"
                                                        : cat.depth_level === 2
                                                            ? "teal"
                                                            : "violet"
                                                }
                                            >
                                                {levelLabel}
                                            </Badge>
                                        ),
                                    };
                                })}
                            value={value.gallery_category_id || null}
                            error={errors.gallery_category_id}
                            onChange={(nextValue) => {
                                onChange(
                                    "gallery_category_id",
                                    nextValue ?? "",
                                );
                                clearError("gallery_category_id");
                            }}
                            searchable
                            clearable
                            autoFocus
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 8 }}>
                        <TextField
                            label={t("input.labels.galleryTitle")}
                            placeholder={t("input.placeholders.galleryTitle")}
                            autoFocus
                            required
                            minLength={5}
                            maxLength={255}
                            value={value.title}
                            error={errors.title}
                            onChange={(event) => {
                                onChange("title", event.currentTarget.value);
                                clearError("title");
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <DateField
                            mode="date"
                            label={t("input.labels.eventDate")}
                            placeholder={t("input.placeholders.eventDate")}
                            value={value.event_date || null}
                            error={errors.event_date}
                            clearable
                            datePickerProps={{
                                valueFormat: "DD-MM-YYYY",
                            }}
                            onChange={(nextValue) => {
                                onChange(
                                    "event_date",
                                    nextValue ? String(nextValue) : "",
                                );
                                clearError("event_date");
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextField
                            label={t("input.labels.slug")}
                            placeholder={t("input.placeholders.slug")}
                            maxLength={255}
                            value={value.slug}
                            error={errors.slug}
                            description={t("input.helptexts.slug")}
                            onChange={(event) => {
                                onChange("slug", event.currentTarget.value);
                                clearError("slug");
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextareaField
                            label={t("input.labels.location")}
                            placeholder={t("input.placeholders.location")}
                            maxLength={255}
                            value={value.location}
                            error={errors.location}
                            onChange={(event) => {
                                onChange("location", event.currentTarget.value);
                                clearError("location");
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextField
                            label={t("input.labels.photographer")}
                            placeholder={t("input.placeholders.photographer")}
                            maxLength={100}
                            value={value.photographer}
                            error={errors.photographer}
                            onChange={(event) => {
                                onChange(
                                    "photographer",
                                    event.currentTarget.value,
                                );
                                clearError("photographer");
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextareaField
                            label={t("input.labels.description")}
                            placeholder={t("input.placeholders.description")}
                            required
                            maxLength={2000}
                            value={value.description}
                            error={errors.description}
                            onChange={(event) => {
                                onChange(
                                    "description",
                                    event.currentTarget.value,
                                );
                                clearError("description");
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t("input.labels.content")}
                            placeholder={t("input.placeholders.content")}
                            value={value.content}
                            error={errors.content}
                            onChange={(nextContent) => {
                                onChange("content", nextContent);
                                clearError("content");
                            }}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
