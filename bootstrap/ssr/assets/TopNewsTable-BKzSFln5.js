import { Badge, Stack, Text, Title } from "@mantine/core";
import { Link } from "@inertiajs/react";
import { t as DataTable } from "./DataTable-DirrYAZm.js";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
import { r as Icon } from "./PageHeader-j1BkaPNM.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/TopNewsTable.tsx
var numberFormat = new Intl.NumberFormat("vi-VN");
function getStatus(status) {
	switch (status.toLowerCase()) {
		case "published": return {
			label: "Đã xuất bản",
			color: "green"
		};
		case "draft": return {
			label: "Bản nháp",
			color: "gray"
		};
		case "pending": return {
			label: "Chờ duyệt",
			color: "yellow"
		};
		default: return {
			label: status,
			color: "blue"
		};
	}
}
function formatDate(value) {
	return value ? new Date(value).toLocaleDateString("vi-VN") : "—";
}
var columns = [
	{
		accessor: "id",
		title: "MÃ BÀI VIẾT",
		render: (item) => /* @__PURE__ */ jsxs(Text, {
			size: "sm",
			fw: 600,
			c: "dimmed",
			children: ["#", item.id]
		})
	},
	{
		accessor: "title",
		title: "TIÊU ĐỀ",
		render: (item) => /* @__PURE__ */ jsx(Link, {
			className: "font-medium text-slate-800 no-underline hover:text-blue-700",
			href: item.detailUrl,
			children: item.title
		})
	},
	{
		accessor: "status",
		title: "TRẠNG THÁI",
		render: (item) => {
			const status = getStatus(item.status);
			return /* @__PURE__ */ jsx(Badge, {
				color: status.color,
				variant: "light",
				radius: "xl",
				children: status.label
			});
		}
	},
	{
		accessor: "publishedAt",
		title: "NGÀY ĐĂNG",
		render: (item) => /* @__PURE__ */ jsx(Text, {
			size: "sm",
			c: "dimmed",
			children: formatDate(item.publishedAt ?? item.createdAt)
		})
	},
	{
		accessor: "views",
		title: "SỐ LƯỢT XEM",
		textAlign: "right",
		render: (item) => /* @__PURE__ */ jsxs("span", {
			className: "inline-flex items-center justify-end gap-1 font-semibold tabular-nums text-blue-700",
			children: [/* @__PURE__ */ jsx(Icon, {
				name: "eye",
				size: 15
			}), numberFormat.format(item.views)]
		})
	}
];
function TopNewsTable({ items }) {
	return /* @__PURE__ */ jsxs(SectionCard, { children: [/* @__PURE__ */ jsxs(Stack, {
		gap: 4,
		p: "md",
		className: "border-b border-slate-100",
		children: [/* @__PURE__ */ jsx(Title, {
			order: 4,
			children: "Top 10 bài viết có lượt xem cao nhất"
		}), /* @__PURE__ */ jsx(Text, {
			size: "sm",
			c: "dimmed",
			children: "Xếp hạng theo tổng lượt đọc của độc giả"
		})]
	}), /* @__PURE__ */ jsx(DataTable, {
		columns,
		records: items,
		idAccessor: "id",
		emptyTitle: "Chưa có bài viết nào.",
		minWidth: 720
	})] });
}
export { TopNewsTable as default };

//# sourceMappingURL=TopNewsTable-BKzSFln5.js.map