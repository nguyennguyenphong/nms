import { Badge } from "@mantine/core";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/ui/data-display/StatusBadge.tsx
var statusColors = {
	active: "green",
	approved: "green",
	archived: "gray",
	cancelled: "gray",
	clicked: "teal",
	completed: "green",
	confirmed: "teal",
	delivered: "green",
	draft: "gray",
	error: "red",
	failed: "red",
	inactive: "gray",
	ongoing: "blue",
	opened: "indigo",
	pending: "yellow",
	planned: "yellow",
	published: "blue",
	refunded: "gray",
	rejected: "red",
	scheduled: "cyan",
	sending: "blue",
	sent: "cyan"
};
var defaultLabels = {
	active: "Đang hoạt động",
	approved: "Đã duyệt",
	archived: "Đã lưu trữ",
	draft: "Bản nháp",
	inactive: "Ngừng hoạt động",
	pending: "Chờ xử lý",
	published: "Đã xuất bản",
	rejected: "Từ chối",
	scheduled: "Đã lên lịch"
};
function StatusBadge({ status, labels = defaultLabels, ...props }) {
	const key = status.toLocaleLowerCase("en-US");
	return /* @__PURE__ */ jsx(Badge, {
		color: statusColors[key] ?? "gray",
		variant: "light",
		...props,
		children: labels[key] ?? status
	});
}
export { StatusBadge as t };

//# sourceMappingURL=StatusBadge-BHJaom4X.js.map