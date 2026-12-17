import { Badge, Stack } from "@mantine/core";
import { Link, usePage } from "@inertiajs/react";
import { n as formatSystemNumber, t as formatSystemDate } from "./systemFormat-CPlfGjD1.js";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { a as SectionCard, i as AppText, r as AppTitle, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/TopNewsTable.tsx
function getStatus(status, t) {
	switch (status.toLowerCase()) {
		case "published": return {
			label: t("dashboard.newsStatusPublished"),
			color: "green"
		};
		case "draft": return {
			label: t("dashboard.newsStatusDraft"),
			color: "gray"
		};
		case "pending": return {
			label: t("dashboard.newsStatusPending"),
			color: "yellow"
		};
		default: return {
			label: status,
			color: "blue"
		};
	}
}
function createColumns(t, generalSettings) {
	const formatDate = (value) => formatSystemDate(value, generalSettings);
	return [
		{
			accessor: "id",
			title: t("dashboard.newsId"),
			render: (item) => /* @__PURE__ */ jsxs(AppText, {
				size: "sm",
				fw: 600,
				c: "dimmed",
				children: ["#", item.id]
			})
		},
		{
			accessor: "title",
			title: t("dashboard.newsTitle"),
			render: (item) => /* @__PURE__ */ jsx(Link, {
				className: "font-medium text-slate-800 no-underline hover:text-blue-700",
				href: item.detailUrl,
				children: item.title
			})
		},
		{
			accessor: "status",
			title: t("dashboard.newsStatus"),
			render: (item) => {
				const status = getStatus(item.status, t);
				return /* @__PURE__ */ jsx(Badge, {
					color: status.color,
					variant: "light",
					radius: "xl",
					children: status.label
				});
			}
		},
		{
			accessor: "publishedAt",
			title: t("dashboard.newsPublishedAt"),
			render: (item) => /* @__PURE__ */ jsx(AppText, {
				size: "sm",
				c: "dimmed",
				children: formatDate(item.publishedAt ?? item.createdAt)
			})
		},
		{
			accessor: "views",
			title: t("dashboard.newsViews"),
			textAlign: "right",
			render: (item) => /* @__PURE__ */ jsxs("span", {
				className: "inline-flex items-center justify-end gap-1 font-semibold tabular-nums text-blue-700",
				children: [/* @__PURE__ */ jsx(Icon, {
					name: "eye",
					size: 15
				}), formatSystemNumber(item.views, generalSettings)]
			})
		}
	];
}
function TopNewsTable({ items }) {
	const { t } = useTranslation();
	const pageProps = usePage().props;
	return /* @__PURE__ */ jsxs(SectionCard, {
		padding: "xs",
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: 4,
			p: "md",
			className: "border-b border-slate-100",
			children: [/* @__PURE__ */ jsx(AppTitle, {
				order: 4,
				children: t("dashboard.top10NewsTitle")
			}), /* @__PURE__ */ jsx(AppText, {
				size: "sm",
				c: "dimmed",
				children: t("dashboard.top10NewsDescription")
			})]
		}), /* @__PURE__ */ jsx(DataTable, {
			columns: createColumns(t, pageProps.systemSettings?.general),
			records: items,
			idAccessor: "id",
			emptyTitle: t("dashboard.top10NewsEmpty"),
			emptyDescription: t("dashboard.top10NewsEmptyDescription"),
			minWidth: 720
		})]
	});
}
export { TopNewsTable as default };

//# sourceMappingURL=TopNewsTable-CrWYdozk.js.map