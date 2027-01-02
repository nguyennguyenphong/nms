import { Badge, Stack } from "@mantine/core";
import { Link, usePage } from "@inertiajs/react";
import { memo, useMemo } from "react";

import type { NewsItem } from "@/features/admin/dashboard/types";
import type { PublicSystemSettings } from "@/shared/providers/AppProviders";
import {
    formatSystemDate,
    formatSystemNumber,
} from "@/shared/utils/systemFormat";
import DataTable, {
    type DataTableColumn,
} from "@/shared/ui/data-display/DataTable";
import SectionCard from "@/shared/ui/layout/SectionCard";
import { Icon } from "@/shared/ui/icons/Icon";
import { useTranslation } from "@/shared/i18n";
import { AppText } from "@/shared/ui/typography/AppText";
import AppTitle from "@/shared/ui/typography/AppTitle";

interface TopNewsTableProps {
    items: NewsItem[];
}

function getStatus(status: string, t: (key: string) => string) {
    switch (status.toLowerCase()) {
        case "published":
            return {
                label: t("dashboard.newsStatusPublished"),
                color: "green",
            };
        case "draft":
            return { label: t("dashboard.newsStatusDraft"), color: "gray" };
        case "pending":
            return { label: t("dashboard.newsStatusPending"), color: "yellow" };
        default:
            return { label: status, color: "blue" };
    }
}

function createColumns(
    t: (key: string) => string,
    generalSettings?: PublicSystemSettings["general"],
): DataTableColumn<NewsItem>[] {
    const formatDate = (value: string | null) =>
        formatSystemDate(value, generalSettings);
    return [
        {
            accessor: "id",
            title: t("dashboard.newsId"),
            render: (item) => (
                <AppText size="sm" fw={600} c="dimmed">
                    #{item.id}
                </AppText>
            ),
        },
        {
            accessor: "title",
            title: t("dashboard.newsTitle"),
            render: (item) => (
                <Link
                    className="font-medium text-slate-800 no-underline hover:text-blue-700"
                    href={item.detailUrl}
                >
                    {item.title}
                </Link>
            ),
        },
        {
            accessor: "status",
            title: t("dashboard.newsStatus"),
            render: (item) => {
                const status = getStatus(item.status, t);

                return (
                    <Badge color={status.color} variant="light" radius="xl">
                        {status.label}
                    </Badge>
                );
            },
        },
        {
            accessor: "publishedAt",
            title: t("dashboard.newsPublishedAt"),
            render: (item) => (
                <AppText size="sm" c="dimmed">
                    {formatDate(item.publishedAt ?? item.createdAt)}
                </AppText>
            ),
        },
        {
            accessor: "views",
            title: t("dashboard.newsViews"),
            textAlign: "right",
            render: (item) => (
                <span className="inline-flex items-center justify-end gap-1 font-semibold tabular-nums text-blue-700">
                    <Icon name="eye" size={15} />
                    {formatSystemNumber(item.views, generalSettings)}
                </span>
            ),
        },
    ];
}

function TopNewsTableComponent({ items }: TopNewsTableProps) {
    const { t } = useTranslation();
    const pageProps = usePage().props as {
        systemSettings?: PublicSystemSettings;
    };
    const generalSettings = pageProps.systemSettings?.general;
    const columns = useMemo(
        () => createColumns(t, generalSettings),
        [generalSettings, t],
    );

    return (
        <SectionCard padding="xs">
            <Stack gap={4} p="md" className="border-b border-slate-100">
                <AppTitle order={4}>{t("dashboard.top10NewsTitle")}</AppTitle>
                <AppText size="sm" c="dimmed">
                    {t("dashboard.top10NewsDescription")}
                </AppText>
            </Stack>
            <DataTable
                columns={columns}
                records={items}
                idAccessor="id"
                emptyTitle={t("dashboard.top10NewsEmpty")}
                emptyDescription={t("dashboard.top10NewsEmptyDescription")}
                minWidth={720}
            />
        </SectionCard>
    );
}

const TopNewsTable = memo(TopNewsTableComponent);
export default TopNewsTable;
