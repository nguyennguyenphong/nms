import { SimpleGrid, Stack } from "@mantine/core";
import { lazy, useMemo, useState } from "react";
import { t as DashboardChartCard } from "./DashboardChartCard-CMR4_ZTN.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { i as AppText } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/EmailSubscriberChart.tsx
var DashboardLineChart = lazy(() => import("./DashboardLineChart-BejwoEF6.js"));
var countFormat = new Intl.NumberFormat("vi-VN");
var averageFormat = new Intl.NumberFormat("vi-VN", { maximumFractionDigits: 1 });
function EmailSubscriberChart({ chart, summary }) {
	const { t } = useTranslation();
	const [period, setPeriod] = useState("7d");
	const data = chart[period];
	const averageUnit = period === "1y" ? t("dashboard.perMonth") : t("dashboard.perDay");
	const chartData = useMemo(() => data.categories.map((category, index) => ({
		category,
		subscribed: data.subscribed[index] ?? 0,
		unsubscribed: data.unsubscribed[index] ?? 0
	})), [data]);
	const series = useMemo(() => [{
		name: "subscribed",
		label: t("dashboard.subscriberLineChartSubscribed"),
		color: "cyan.6"
	}, {
		name: "unsubscribed",
		label: t("dashboard.subscriberLineChartUnsubscribed"),
		color: "red.5",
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
					children: t("dashboard.subscriberNewInPeriod")
				}), /* @__PURE__ */ jsx(AppText, {
					fw: 700,
					c: "cyan",
					children: countFormat.format(data.total_subscribed)
				})]
			}),
			/* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				className: "text-center",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: t("dashboard.subscriberUnsubscribedInPeriod")
				}), /* @__PURE__ */ jsx(AppText, {
					fw: 700,
					c: "red",
					children: countFormat.format(data.total_unsubscribed)
				})]
			}),
			/* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				className: "text-center",
				children: [/* @__PURE__ */ jsx(AppText, {
					size: "xs",
					c: "dimmed",
					children: t("dashboard.subscriberAverage")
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
					children: t("dashboard.subscriberActiveTotal")
				}), /* @__PURE__ */ jsxs(AppText, {
					fw: 700,
					c: "teal",
					children: [
						countFormat.format(summary.active),
						" / ",
						countFormat.format(summary.total)
					]
				})]
			})
		]
	});
	return /* @__PURE__ */ jsx(DashboardChartCard, {
		icon: "mail",
		iconColor: "cyan",
		title: t("dashboard.emailSubscriberTitle"),
		description: t("dashboard.emailSubscriberDescription"),
		period,
		onPeriodChange: setPeriod,
		bottomSummary,
		children: /* @__PURE__ */ jsx(DashboardLineChart, {
			ariaLabel: t("dashboard.subscriberLineChartLabel"),
			data: chartData,
			series
		})
	});
}
export { EmailSubscriberChart as default };

//# sourceMappingURL=EmailSubscriberChart-BDblWemh.js.map