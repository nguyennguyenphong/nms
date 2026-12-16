import { Badge, Group, Skeleton, Stack, ThemeIcon } from "@mantine/core";
import { Suspense } from "react";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { a as SectionCard, i as AppText, r as AppTitle, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/DashboardChartCard.tsx
var periods = [
	{
		value: "7d",
		labelKey: "dashboard.last7Days"
	},
	{
		value: "30d",
		labelKey: "dashboard.last30Days"
	},
	{
		value: "90d",
		labelKey: "dashboard.last90Days"
	},
	{
		value: "1y",
		labelKey: "dashboard.last1Year"
	}
];
function DashboardChartCard({ icon, iconColor, title, description, badge, badgeColor = "teal", period, onPeriodChange, topSummary, bottomSummary, children }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SectionCard, {
		padding: "xs",
		children: [
			/* @__PURE__ */ jsxs(Group, {
				justify: "space-between",
				align: "center",
				gap: "md",
				p: "sm",
				className: "border-b border-slate-100",
				children: [/* @__PURE__ */ jsxs("div", {
					className: "flex min-w-0 items-center gap-3",
					children: [/* @__PURE__ */ jsx(ThemeIcon, {
						size: 42,
						radius: "md",
						color: iconColor,
						variant: "light",
						children: /* @__PURE__ */ jsx(Icon, {
							name: icon,
							size: 21
						})
					}), /* @__PURE__ */ jsxs("div", {
						className: "min-w-0",
						children: [/* @__PURE__ */ jsxs(Group, {
							gap: "xs",
							align: "center",
							children: [/* @__PURE__ */ jsx(AppTitle, {
								order: 4,
								children: title
							}), badge ? /* @__PURE__ */ jsx(Badge, {
								size: "xs",
								color: badgeColor,
								variant: "dot",
								children: badge
							}) : null]
						}), /* @__PURE__ */ jsx(AppText, {
							size: "sm",
							c: "dimmed",
							children: description
						})]
					})]
				}), /* @__PURE__ */ jsx(Group, {
					gap: 4,
					role: "group",
					"aria-label": title,
					children: periods.map((option) => /* @__PURE__ */ jsx(AppButton, {
						size: "xs",
						variant: period === option.value ? "light" : "subtle",
						"aria-pressed": period === option.value,
						onClick: () => onPeriodChange(option.value),
						children: t(option.labelKey)
					}, option.value))
				})]
			}),
			topSummary,
			/* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				p: "md",
				children: [/* @__PURE__ */ jsx("div", {
					className: "w-full min-w-0",
					children: /* @__PURE__ */ jsx(Suspense, {
						fallback: /* @__PURE__ */ jsx(Skeleton, {
							h: 280,
							radius: "md",
							animate: true
						}),
						children
					})
				}), bottomSummary]
			})
		]
	});
}
export { DashboardChartCard as t };

//# sourceMappingURL=DashboardChartCard-CMR4_ZTN.js.map