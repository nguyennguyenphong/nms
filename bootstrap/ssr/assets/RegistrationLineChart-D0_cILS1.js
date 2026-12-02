import { LineChart } from "@mantine/charts";
import { jsx } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/RegistrationLineChart.tsx
var countFormat = new Intl.NumberFormat("vi-VN");
function RegistrationLineChart({ data }) {
	const chartData = data.categories.map((category, index) => ({
		category,
		users: data.users[index] ?? 0,
		buddhists: data.buddhists[index] ?? 0
	}));
	return /* @__PURE__ */ jsx(LineChart, {
		"aria-label": "Biểu đồ số tài khoản và hồ sơ Phật tử đăng ký",
		h: 280,
		data: chartData,
		dataKey: "category",
		series: [{
			name: "users",
			label: "Tài khoản người dùng",
			color: "blue.6"
		}, {
			name: "buddhists",
			label: "Hồ sơ Phật tử",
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

//# sourceMappingURL=RegistrationLineChart-D0_cILS1.js.map