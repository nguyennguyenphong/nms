import { Group, SimpleGrid, Skeleton, Stack, Text, ThemeIcon, Title } from "@mantine/core";
import { r as Icon } from "./PageHeader-j1BkaPNM.js";
import { Suspense, lazy, useState } from "react";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/UserRegistrationChart.tsx
var RegistrationLineChart = lazy(() => import("./RegistrationLineChart-D0_cILS1.js"));
var periods = [
	{
		value: "7d",
		label: "7 ngày"
	},
	{
		value: "30d",
		label: "30 ngày"
	},
	{
		value: "90d",
		label: "90 ngày"
	},
	{
		value: "1y",
		label: "1 năm"
	}
];
var countFormat = new Intl.NumberFormat("vi-VN");
var averageFormat = new Intl.NumberFormat("vi-VN", { maximumFractionDigits: 1 });
function UserRegistrationChart({ chart, summary }) {
	const [period, setPeriod] = useState("7d");
	const data = chart[period];
	const averageUnit = period === "1y" ? "/ tháng" : "/ ngày";
	return /* @__PURE__ */ jsxs(SectionCard, { children: [/* @__PURE__ */ jsxs(Group, {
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
				color: "blue",
				variant: "light",
				children: /* @__PURE__ */ jsx(Icon, {
					name: "users",
					size: 21
				})
			}), /* @__PURE__ */ jsxs("div", {
				className: "min-w-0",
				children: [/* @__PURE__ */ jsx(Title, {
					order: 4,
					children: "Số tài khoản đăng ký mới"
				}), /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					children: "Theo dõi tăng trưởng tài khoản thành viên và hồ sơ Phật tử"
				})]
			})]
		}), /* @__PURE__ */ jsx(Group, {
			gap: 4,
			role: "group",
			"aria-label": "Khoảng thời gian thống kê",
			children: periods.map((option) => /* @__PURE__ */ jsx(AppButton, {
				size: "xs",
				variant: period === option.value ? "light" : "subtle",
				"aria-pressed": period === option.value,
				onClick: () => setPeriod(option.value),
				children: option.label
			}, option.value))
		})]
	}), /* @__PURE__ */ jsxs(Stack, {
		gap: "md",
		p: "md",
		children: [/* @__PURE__ */ jsx("div", {
			className: "w-full min-w-0",
			children: /* @__PURE__ */ jsx(Suspense, {
				fallback: /* @__PURE__ */ jsx(Skeleton, { h: 280 }),
				children: /* @__PURE__ */ jsx(RegistrationLineChart, { data })
			})
		}), /* @__PURE__ */ jsxs(SimpleGrid, {
			cols: {
				base: 2,
				md: 4
			},
			spacing: "sm",
			children: [
				/* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					className: "text-center",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: "Tài khoản mới trong kỳ"
					}), /* @__PURE__ */ jsx(Text, {
						fw: 700,
						c: "blue",
						children: countFormat.format(data.total_users)
					})]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					className: "text-center",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: "Phật tử quy y trong kỳ"
					}), /* @__PURE__ */ jsx(Text, {
						fw: 700,
						c: "green",
						children: countFormat.format(data.total_buddhists)
					})]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					className: "text-center",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: "Đăng ký trung bình"
					}), /* @__PURE__ */ jsxs(Text, {
						fw: 700,
						children: [
							averageFormat.format(data.avg),
							" ",
							averageUnit
						]
					})]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					className: "text-center",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: "Tỷ lệ kích hoạt"
					}), /* @__PURE__ */ jsxs(Text, {
						fw: 700,
						c: "cyan",
						children: [averageFormat.format(summary.active_rate), "%"]
					})]
				})
			]
		})]
	})] });
}
export { UserRegistrationChart as default };

//# sourceMappingURL=UserRegistrationChart-IDpf969a.js.map