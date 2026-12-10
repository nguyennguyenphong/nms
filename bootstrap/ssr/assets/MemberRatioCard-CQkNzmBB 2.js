import { DonutChart } from "@mantine/charts";
import { Badge, Group, SimpleGrid, Stack, ThemeIcon } from "@mantine/core";
import { IconChartDonut } from "@tabler/icons-react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/MemberRatioCard-CfT3SYFr.js
import { a as AppText, i as AppTitle, o as SectionCard } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { a as AppText, o as AppTitle, s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/MemberRatioCard-CQkNzmBB 2.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/MemberRatioCard.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
var percentFormat = new Intl.NumberFormat("vi-VN", { maximumFractionDigits: 1 });
function MemberRatioCard({ buddhists, monastics, volunteers, subscribers }) {
	const { t } = useTranslation();
	const segments = [
		{
			label: t("dashboard.buddhists"),
			count: buddhists,
			color: "#206bc4"
		},
		{
			label: t("dashboard.monastics"),
			count: monastics,
			color: "#2fb344"
		},
		{
			label: t("dashboard.volunteers"),
			count: volunteers,
			color: "#f59f00"
		},
		{
			label: t("dashboard.subscribers"),
			count: subscribers,
			color: "#15aabf"
		}
	];
	const total = segments.reduce((sum, segment) => sum + segment.count, 0);
	const chartData = total > 0 ? segments.filter((segment) => segment.count > 0).map((segment) => ({
		name: segment.label,
		value: segment.count,
		color: segment.color
	})) : [{
		name: t("dashboard.noData"),
		value: 1,
		color: "gray.2"
	}];
	return /* @__PURE__ */ jsxs(SectionCard, {
		padding: "xs",
		children: [/* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "center",
			gap: "md",
			p: "md",
			className: "border-b border-slate-100",
			children: [/* @__PURE__ */ jsxs("div", {
				className: "flex min-w-0 items-center gap-3",
				children: [/* @__PURE__ */ jsx(ThemeIcon, {
					size: 42,
					radius: "md",
					color: "green",
					variant: "light",
					children: /* @__PURE__ */ jsx(IconChartDonut, { size: 21 })
				}), /* @__PURE__ */ jsxs("div", {
					className: "min-w-0",
					children: [/* @__PURE__ */ jsx(AppTitle, {
						order: 4,
						children: t("dashboard.memberRatioTitle")
					}), /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("dashboard.memberRatioDescription")
					})]
				})]
			}), /* @__PURE__ */ jsxs(Badge, {
				color: "gray",
				variant: "light",
				radius: "xl",
				children: [
					numberFormat.format(total),
					" ",
					t("dashboard.members")
				]
			})]
		}), /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			p: "md",
			children: [/* @__PURE__ */ jsx(DonutChart, {
				data: chartData,
				size: 220,
				thickness: 20,
				paddingAngle: 2,
				chartLabel: numberFormat.format(total),
				withTooltip: total > 0,
				tooltipDataSource: "segment",
				mx: "auto"
			}), /* @__PURE__ */ jsx(SimpleGrid, {
				cols: {
					base: 2,
					sm: 4
				},
				spacing: "sm",
				children: segments.map((segment) => {
					const percent = total > 0 ? segment.count / total * 100 : 0;
					return /* @__PURE__ */ jsxs(Stack, {
						gap: 3,
						className: "text-center",
						children: [
							/* @__PURE__ */ jsxs(Group, {
								justify: "center",
								gap: 6,
								wrap: "nowrap",
								children: [/* @__PURE__ */ jsx("span", {
									"aria-hidden": "true",
									className: "h-2.5 w-2.5 shrink-0 rounded-full",
									style: { backgroundColor: segment.color }
								}), /* @__PURE__ */ jsx(AppText, {
									size: "xs",
									c: "dimmed",
									lineClamp: 1,
									children: segment.label
								})]
							}),
							/* @__PURE__ */ jsx(AppText, {
								size: "sm",
								fw: 700,
								children: numberFormat.format(segment.count)
							}),
							/* @__PURE__ */ jsxs(AppText, {
								size: "xs",
								c: "dimmed",
								children: [percentFormat.format(percent), "%"]
							})
						]
					}, segment.label);
				})
			})]
		})]
	});
}
export { MemberRatioCard as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/MemberRatioCard-CfT3SYFr.js
//# sourceMappingURL=MemberRatioCard-CfT3SYFr.js.map
========
//# sourceMappingURL=MemberRatioCard-CQkNzmBB.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/MemberRatioCard-CQkNzmBB 2.js
