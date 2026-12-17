import { LineChart } from "@mantine/charts";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/DashboardLineChart.tsx
function DashboardLineChart({ ariaLabel, data, series }) {
	const { formatNumber } = useSystemFormat();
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
		valueFormatter: (value) => formatNumber(value),
		xAxisProps: { minTickGap: 24 },
		gridAxis: "y",
		tickLine: "none"
	});
}
export { DashboardLineChart as default };

//# sourceMappingURL=DashboardLineChart-BxI-n540.js.map