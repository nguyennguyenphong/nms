import { usePoll } from "@inertiajs/react";
import { SimpleGrid } from "@mantine/core";
import { lazy, useMemo, useState } from "react";
import { t as DashboardChartCard } from "./DashboardChartCard-CMR4_ZTN.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { i as AppText, r as AppTitle } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/SiteTrafficChart.tsx
var DashboardLineChart = lazy(() => import("./DashboardLineChart-BxI-n540.js"));
function SiteTrafficChart({ data }) {
	const { t } = useTranslation();
	const { formatNumber } = useSystemFormat();
	const [period, setPeriod] = useState("7d");
	usePoll(1e4, { only: ["siteTrafficData"] });
	const activeData = data.chart[period];
	const { summary } = data;
	const chartData = useMemo(() => activeData.categories.map((category, index) => ({
		category,
		visitors: activeData.visitors[index] ?? 0,
		pageviews: activeData.pageviews[index] ?? 0
	})), [activeData]);
	const series = useMemo(() => [{
		name: "visitors",
		label: t("dashboard.trafficLineChartVisitors"),
		color: "teal.6"
	}, {
		name: "pageviews",
		label: t("dashboard.trafficLineChartPageviews"),
		color: "indigo.6",
		strokeDasharray: "6 4"
	}], [t]);
	const topSummary = /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 2,
			sm: 4
		},
		spacing: "sm",
		p: "sm",
		children: [
			/* @__PURE__ */ jsxs("div", {
				className: "rounded-lg bg-teal-50/70 p-3 dark:bg-teal-950/30",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: t("dashboard.onlineNow")
				}), /* @__PURE__ */ jsx(AppTitle, {
					order: 3,
					c: "teal.7",
					children: formatNumber(summary.online_now)
				})]
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "rounded-lg bg-slate-50 p-3 dark:bg-slate-900",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: t("dashboard.todayVisitors")
				}), /* @__PURE__ */ jsx(AppTitle, {
					order: 3,
					children: formatNumber(summary.today_visitors)
				})]
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "rounded-lg bg-slate-50 p-3 dark:bg-slate-900",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: t("dashboard.todayPageviews")
				}), /* @__PURE__ */ jsx(AppTitle, {
					order: 3,
					children: formatNumber(summary.today_pageviews)
				})]
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "rounded-lg bg-slate-50 p-3 dark:bg-slate-900",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: t("dashboard.totalPageviews")
				}), /* @__PURE__ */ jsx(AppTitle, {
					order: 3,
					children: formatNumber(activeData.total_pageviews)
				})]
			})
		]
	});
	return /* @__PURE__ */ jsx(DashboardChartCard, {
		icon: "activity",
		iconColor: "teal",
		title: t("dashboard.siteTrafficTitle"),
		description: t("dashboard.siteTrafficDescription"),
		badge: t("dashboard.realtimeActive"),
		period,
		onPeriodChange: setPeriod,
		topSummary,
		children: /* @__PURE__ */ jsx(DashboardLineChart, {
			ariaLabel: t("dashboard.trafficLineChartLabel"),
			data: chartData,
			series
		})
	});
}
export { SiteTrafficChart as default };

//# sourceMappingURL=SiteTrafficChart-DcdRMBPO.js.map