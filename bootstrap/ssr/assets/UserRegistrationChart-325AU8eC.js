import { Group, SimpleGrid, Skeleton, Stack, ThemeIcon } from "@mantine/core";
import { a as AppText, i as Icon, o as AppTitle, s as SectionCard } from "./LanguageSwitcher-CXnGGUly.js";
import { Suspense, lazy, useState } from "react";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { n as useTranslation } from "../ssr.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/UserRegistrationChart.tsx
var RegistrationLineChart = lazy(() => import("./RegistrationLineChart-CttRnOkX.js"));
var periods = [
	{
		value: "7d",
		label: "dashboard.last7Days"
	},
	{
		value: "30d",
		label: "dashboard.last30Days"
	},
	{
		value: "90d",
		label: "dashboard.last90Days"
	},
	{
		value: "1y",
		label: "dashboard.last1Year"
	}
];
var countFormat = new Intl.NumberFormat("vi-VN");
var averageFormat = new Intl.NumberFormat("vi-VN", { maximumFractionDigits: 1 });
function UserRegistrationChart({ chart, summary }) {
	const { t } = useTranslation();
	const [period, setPeriod] = useState("7d");
	const data = chart[period];
	const averageUnit = period === "1y" ? t("dashboard.perMonth") : t("dashboard.perDay");
	return /* @__PURE__ */ jsxs(SectionCard, {
		padding: "xs",
		children: [/* @__PURE__ */ jsxs(Group, {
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
					children: [/* @__PURE__ */ jsx(AppTitle, {
						order: 4,
						children: t("dashboard.userRegistrationTitle")
					}), /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: t("dashboard.userRegistrationDescription")
					})]
				})]
			}), /* @__PURE__ */ jsx(Group, {
				gap: 4,
				role: "group",
				"aria-label": t("dashboard.userRegistrationTitle"),
				children: periods.map((option) => /* @__PURE__ */ jsx(AppButton, {
					size: "xs",
					variant: period === option.value ? "light" : "subtle",
					"aria-pressed": period === option.value,
					onClick: () => setPeriod(option.value),
					children: t(option.label)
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
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "xs",
							c: "dimmed",
							children: t("dashboard.accountNewRegistration")
						}), /* @__PURE__ */ jsx(AppText, {
							fw: 700,
							c: "blue",
							children: countFormat.format(data.total_users)
						})]
					}),
					/* @__PURE__ */ jsxs(Stack, {
						gap: 2,
						className: "text-center",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "xs",
							c: "dimmed",
							children: t("dashboard.accountNewBuddhists")
						}), /* @__PURE__ */ jsx(AppText, {
							fw: 700,
							c: "green",
							children: countFormat.format(data.total_buddhists)
						})]
					}),
					/* @__PURE__ */ jsxs(Stack, {
						gap: 2,
						className: "text-center",
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "xs",
							c: "dimmed",
							children: t("dashboard.accountAverageRegistration")
						}), /* @__PURE__ */ jsxs(AppText, {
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
						children: [/* @__PURE__ */ jsx(AppText, {
							size: "xs",
							c: "dimmed",
							children: t("dashboard.accountActiveRate")
						}), /* @__PURE__ */ jsxs(AppText, {
							fw: 700,
							c: "cyan",
							children: [averageFormat.format(summary.active_rate), "%"]
						})]
					})
				]
			})]
		})]
	});
}
export { UserRegistrationChart as default };

//# sourceMappingURL=UserRegistrationChart-325AU8eC.js.map