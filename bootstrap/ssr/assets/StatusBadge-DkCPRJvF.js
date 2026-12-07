import { Badge } from "@mantine/core";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/ui/data-display/StatusBadge.tsx
var statusColors = {
	active: "green",
	approved: "green",
	draft: "gray",
	error: "red",
	inactive: "gray",
	pending: "yellow",
	published: "blue",
	rejected: "red"
};
var defaultLabels = {
	active: "Đang hoạt động",
	approved: "Đã duyệt",
	draft: "Bản nháp",
	inactive: "Ngừng hoạt động",
	pending: "Chờ xử lý",
	published: "Đã xuất bản",
	rejected: "Từ chối"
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

//# sourceMappingURL=StatusBadge-DkCPRJvF.js.map