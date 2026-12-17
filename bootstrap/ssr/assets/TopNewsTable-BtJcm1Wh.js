import { Badge, Stack } from "@mantine/core";
import { Link, usePage } from "@inertiajs/react";
import { t as DataTable } from "./DataTable-CyjNcuqg.js";
import { a as SectionCard, i as AppText, r as AppTitle, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/utils/systemFormat.ts
function extractDateParts(date, timeZone) {
	const parts = new Intl.DateTimeFormat("en-GB", {
		timeZone,
		year: "numeric",
		month: "2-digit",
		day: "2-digit",
		hour: "2-digit",
		minute: "2-digit",
		second: "2-digit",
		hour12: false
	}).formatToParts(date);
	const get = (type) => parts.find((p) => p.type === type)?.value ?? "";
	return {
		day: get("day"),
		month: get("month"),
		year: get("year"),
		hour: get("hour") === "24" ? "00" : get("hour"),
		minute: get("minute"),
		second: get("second")
	};
}
function parseFlexibleDate(input) {
	if (input instanceof Date) return Number.isNaN(input.getTime()) ? null : input;
	const trimmed = input.trim();
	if (!trimmed) return null;
	const dmyMatch = trimmed.match(/^(\d{2})[/-](\d{2})[/-](\d{4})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?$/);
	if (dmyMatch) {
		const [, dd, mm, yyyy, hh = "00", min = "00", ss = "00"] = dmyMatch;
		const parsed = /* @__PURE__ */ new Date(`${yyyy}-${mm}-${dd}T${hh}:${min}:${ss}`);
		return Number.isNaN(parsed.getTime()) ? null : parsed;
	}
	const parsed = new Date(trimmed);
	return Number.isNaN(parsed.getTime()) ? null : parsed;
}
/**
* Format a date string or Date instance according to system general settings.
*/
function formatSystemDate(input, settings) {
	if (!input) return "—";
	const date = parseFlexibleDate(input);
	if (!date) return String(input);
	const timeZone = typeof settings?.timezone === "string" && settings.timezone.trim() !== "" ? settings.timezone : "Asia/Ho_Chi_Minh";
	const format = typeof settings?.date_format === "string" && settings.date_format.trim() !== "" ? settings.date_format : "d/m/Y";
	const { day, month, year } = extractDateParts(date, timeZone);
	return format.replace("Y", year).replace("m", month).replace("d", day);
}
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
				}), numberFormat.format(item.views)]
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

//# sourceMappingURL=TopNewsTable-BtJcm1Wh.js.map