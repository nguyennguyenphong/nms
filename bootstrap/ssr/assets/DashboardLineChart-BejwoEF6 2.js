import { LineChart } from "@mantine/charts";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/DashboardLineChart.tsx
var countFormat = new Intl.NumberFormat("vi-VN");
function DashboardLineChart({ ariaLabel, data, series }) {
	return /* @__PURE__ */ jsx(LineChart, {
		"aria-label": ariaLabel,
		h: 280,
		data,
		dataKey: "category",
		series,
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
export { DashboardLineChart as default };

//# sourceMappingURL=DashboardLineChart-BejwoEF6.js.map