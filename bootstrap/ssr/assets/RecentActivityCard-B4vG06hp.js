import { Avatar, Badge, Group, ScrollArea, Stack } from "@mantine/core";
import { Link } from "@inertiajs/react";
<<<<<<<< HEAD:bootstrap/ssr/assets/RecentActivityCard-B4vG06hp.js
import { a as AppText, i as AppTitle, o as SectionCard, s as Icon } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { a as AppText, i as Icon, o as AppTitle, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/RecentActivityCard-DPnSi-lC 2.js
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/RecentActivityCard.tsx
var activityColors = {
	"Hệ thống": "gray",
	"Tin tức": "blue",
	"Bình luận": "yellow",
	"Sự kiện": "green"
};
function RecentActivityCard({ items, viewAllUrl }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(SectionCard, {
		padding: "xs",
		children: [/* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			p: "md",
			className: "border-b border-slate-100",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex min-w-0 items-center gap-3",
				children: [/* @__PURE__ */ jsx(Avatar, {
					color: "blue",
					variant: "light",
					radius: "md",
					size: "md",
					children: /* @__PURE__ */ jsx(Icon, {
						name: "activity",
						size: 18
					})
				}), /* @__PURE__ */ jsxs("div", {
					className: "min-w-0",
					children: [/* @__PURE__ */ jsx(AppTitle, {
						order: 4,
						children: t("dashboard.recentActivityTitle")
					}), /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						lineClamp: 1,
						children: t("dashboard.recentActivityDescription")
					})]
				})]
			}), /* @__PURE__ */ jsx(Link, {
				className: "shrink-0 text-sm font-medium text-blue-700 no-underline hover:underline",
				href: viewAllUrl,
				children: t("actions.viewAll")
			})]
		}), /* @__PURE__ */ jsx(ScrollArea, {
			h: 350,
			type: "auto",
			offsetScrollbars: true,
			className: "p-3",
			children: items.length > 0 ? /* @__PURE__ */ jsx(Stack, {
				gap: "sm",
				children: items.slice(0, 15).map((item, index) => /* @__PURE__ */ jsxs(Group, {
					align: "flex-start",
					wrap: "nowrap",
					gap: "sm",
					p: "sm",
					className: "min-w-0 rounded-lg border border-slate-100 bg-slate-50",
					children: [/* @__PURE__ */ jsx(Avatar, {
						color: activityColors[item.type] ?? "blue",
						variant: "light",
						radius: "xl",
						size: "sm",
						children: /* @__PURE__ */ jsx(Icon, {
							name: "activity",
							size: 15
						})
					}), /* @__PURE__ */ jsxs(Stack, {
						gap: 4,
						className: "min-w-0 flex-1",
						children: [
							/* @__PURE__ */ jsxs(Group, {
								justify: "space-between",
								gap: "xs",
								wrap: "nowrap",
								children: [/* @__PURE__ */ jsx(Badge, {
									color: activityColors[item.type] ?? "blue",
									variant: "light",
									size: "xs",
									radius: "xl",
									children: item.type
								}), /* @__PURE__ */ jsx(AppText, {
									size: "xs",
									c: "dimmed",
									className: "shrink-0",
									children: item.timeAgo
								})]
							}),
							item.href ? /* @__PURE__ */ jsx(Link, {
								className: "block truncate text-sm font-semibold text-slate-800 no-underline hover:text-blue-700",
								href: item.href,
								title: item.title,
								children: item.title
							}) : /* @__PURE__ */ jsx(AppText, {
								size: "sm",
								fw: 600,
								lineClamp: 2,
								children: item.title
							}),
							/* @__PURE__ */ jsx(AppText, {
								size: "xs",
								c: "dimmed",
								lineClamp: 1,
								children: item.userName
							})
						]
					})]
				}, `${item.type}-${item.timeAgo}-${index}`))
			}) : /* @__PURE__ */ jsx(AppText, {
				size: "sm",
				c: "dimmed",
				ta: "center",
				py: "xl",
				children: t("dashboard.noRecentActivity")
			})
		})]
	});
}
export { RecentActivityCard as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/RecentActivityCard-B4vG06hp.js
//# sourceMappingURL=RecentActivityCard-B4vG06hp.js.map
========
//# sourceMappingURL=RecentActivityCard-DPnSi-lC.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/RecentActivityCard-DPnSi-lC 2.js
