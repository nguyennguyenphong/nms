import { SimpleGrid, Stack } from "@mantine/core";
import { lazy, useMemo, useState } from "react";
import { t as DashboardChartCard } from "./DashboardChartCard-CMR4_ZTN.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { i as AppText } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/UserRegistrationChart.tsx
var DashboardLineChart = lazy(() => import("./DashboardLineChart-BejwoEF6.js"));
var countFormat = new Intl.NumberFormat("vi-VN");
var averageFormat = new Intl.NumberFormat("vi-VN", { maximumFractionDigits: 1 });
function UserRegistrationChart({ chart, summary }) {
	const { t } = useTranslation();
	const [period, setPeriod] = useState("7d");
	const data = chart[period];
	const averageUnit = period === "1y" ? t("dashboard.perMonth") : t("dashboard.perDay");
	const chartData = useMemo(() => data.categories.map((category, index) => ({
		category,
		users: data.users[index] ?? 0,
		buddhists: data.buddhists[index] ?? 0
	})), [data]);
	const series = useMemo(() => [{
		name: "users",
		label: t("dashboard.registrationLineChartUsers"),
		color: "blue.6"
	}, {
		name: "buddhists",
		label: t("dashboard.registrationLineChartBuddhists"),
		color: "green.6",
		strokeDasharray: "6 4"
	}], [t]);
	const bottomSummary = /* @__PURE__ */ jsxs(SimpleGrid, {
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
	});
	return /* @__PURE__ */ jsx(DashboardChartCard, {
		icon: "users",
		iconColor: "blue",
		title: t("dashboard.userRegistrationTitle"),
		description: t("dashboard.userRegistrationDescription"),
		period,
		onPeriodChange: setPeriod,
		bottomSummary,
		children: /* @__PURE__ */ jsx(DashboardLineChart, {
			ariaLabel: t("dashboard.registrationLineChartLabel"),
			data: chartData,
			series
		})
	});
}
export { UserRegistrationChart as default };

//# sourceMappingURL=UserRegistrationChart-C8bd5v60.js.map