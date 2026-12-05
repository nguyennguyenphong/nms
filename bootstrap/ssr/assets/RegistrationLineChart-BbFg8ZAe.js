import { LineChart } from "@mantine/charts";
import { c as useTranslation } from "./LanguageSwitcher-Dfh3BNa4.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/RegistrationLineChart.tsx
var countFormat = new Intl.NumberFormat("vi-VN");
function RegistrationLineChart({ data }) {
	const { t } = useTranslation();
	const chartData = data.categories.map((category, index) => ({
		category,
		users: data.users[index] ?? 0,
		buddhists: data.buddhists[index] ?? 0
	}));
	return /* @__PURE__ */ jsx(LineChart, {
		"aria-label": t("dashboard.registrationLineChartLabel"),
		h: 280,
		data: chartData,
		dataKey: "category",
		series: [{
			name: "users",
			label: t("dashboard.registrationLineChartUsers"),
			color: "blue.6"
		}, {
			name: "buddhists",
			label: t("dashboard.registrationLineChartBuddhists"),
			color: "green.6",
			strokeDasharray: "6 4"
		}],
		curveType: "monotone",
		withLegend: true,
		legendProps: {
			verticalAlign: "bottom",
			align: "center"
		},
		valueFormatter: (value) => countFormat.format(value),
		xAxisProps: { minTickGap: 24 },
		gridAxis: "y",
		tickLine: "none"
	});
}
export { RegistrationLineChart as default };

//# sourceMappingURL=RegistrationLineChart-BbFg8ZAe.js.map