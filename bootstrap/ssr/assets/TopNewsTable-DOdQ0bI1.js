import { Badge, Stack } from "@mantine/core";
import { Link } from "@inertiajs/react";
<<<<<<<< HEAD:bootstrap/ssr/assets/TopNewsTable-nbOghYKV.js
import { t as DataTable } from "./DataTable-yQ97VrJU.js";
import { a as AppText, i as AppTitle, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { t as DataTable } from "./DataTable-CG6MzSWd.js";
import { a as AppText, i as Icon, o as AppTitle, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/TopNewsTable-DOdQ0bI1.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/TopNewsTable.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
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
function createColumns(t, locale) {
	const dateFormat = new Intl.DateTimeFormat(locale);
	const formatDate = (value) => value ? dateFormat.format(new Date(value)) : "—";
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
				}), numberFormat.format(item.views)]
			})
		}
	];
}
function TopNewsTable({ items }) {
	const { t } = useTranslation();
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
			columns: createColumns(t, "vi-VN"),
			records: items,
			idAccessor: "id",
			emptyTitle: t("dashboard.top10NewsEmpty"),
			emptyDescription: t("dashboard.top10NewsEmptyDescription"),
			minWidth: 720
		})]
	});
}
export { TopNewsTable as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/TopNewsTable-nbOghYKV.js
//# sourceMappingURL=TopNewsTable-nbOghYKV.js.map
========
//# sourceMappingURL=TopNewsTable-DOdQ0bI1.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/TopNewsTable-DOdQ0bI1.js
