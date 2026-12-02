import { DonutChart } from "@mantine/charts";
import { Badge, Group, SimpleGrid, Stack, Text, ThemeIcon, Title } from "@mantine/core";
import { IconChartDonut } from "@tabler/icons-react";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/MemberRatioCard.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
var percentFormat = new Intl.NumberFormat("vi-VN", { maximumFractionDigits: 1 });
function MemberRatioCard({ buddhists, monastics, volunteers, subscribers }) {
	const segments = [
		{
			label: "Phật tử quy y",
			count: buddhists,
			color: "#206bc4"
		},
		{
			label: "Tăng chúng",
			count: monastics,
			color: "#2fb344"
		},
		{
			label: "Tình nguyện viên",
			count: volunteers,
			color: "#f59f00"
		},
		{
			label: "Độc giả nhận tin",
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
		name: "Chưa có dữ liệu",
		value: 1,
		color: "gray.2"
	}];
	return /* @__PURE__ */ jsxs(SectionCard, { children: [/* @__PURE__ */ jsxs(Group, {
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
				children: [/* @__PURE__ */ jsx(Title, {
					order: 4,
					children: "Cơ cấu thành viên & Tăng chúng"
				}), /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					children: "Tỷ lệ phân bổ các lực lượng Phật sự"
				})]
			})]
		}), /* @__PURE__ */ jsxs(Badge, {
			color: "gray",
			variant: "light",
			radius: "xl",
			children: [numberFormat.format(total), " tổng số"]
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
							}), /* @__PURE__ */ jsx(Text, {
								size: "xs",
								c: "dimmed",
								lineClamp: 1,
								children: segment.label
							})]
						}),
						/* @__PURE__ */ jsx(Text, {
							size: "sm",
							fw: 700,
							children: numberFormat.format(segment.count)
						}),
						/* @__PURE__ */ jsxs(Text, {
							size: "xs",
							c: "dimmed",
							children: [percentFormat.format(percent), "%"]
						})
					]
				}, segment.label);
			})
		})]
	})] });
}
export { MemberRatioCard as default };

//# sourceMappingURL=MemberRatioCard-BxIyn3PX.js.map