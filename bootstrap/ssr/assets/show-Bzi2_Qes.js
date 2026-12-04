import { router } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { t as EventForm } from "./EventForm-cr_AJ-Gf.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-1mHYHsIp.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as Icon } from "./Icon-CeEcISw5.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/show.tsx
function TempleEventShow({ item, categories, urls }) {
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: "Chỉnh sửa sự kiện",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: "Chỉnh sửa sự kiện",
				description: "Hiển thị đầy đủ thông tin chi tiết của một sự kiện, bao gồm tên sự kiện, danh mục, nội dung mô tả, thời gian tổ chức, địa điểm, hình ảnh và trạng thái hiển thị. Hỗ trợ người quản trị kiểm tra, theo dõi và nắm bắt toàn bộ thông tin sự kiện, phục vụ công tác quản lý và kiểm soát nội dung trên hệ thống.",
				breadcrumbs: [
					{ label: "Quản trị" },
					{
						label: "Sự kiện",
						href: urls.index
					},
					{ label: item.title }
				],
				actions: /* @__PURE__ */ jsx(AppButton, {
					onClick: () => router.visit(urls.deleteConfirmation ?? urls.index),
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "trash",
						size: 17
					}),
					variant: "filled",
					color: "red",
					children: "Xóa dữ liệu"
				})
			}), /* @__PURE__ */ jsx(EventForm, {
				item,
				categories,
				indexUrl: urls.index,
				actionUrl: urls.update,
				deleteUrl: urls.deleteConfirmation
			})]
		})
	});
}
export { TempleEventShow as default };

//# sourceMappingURL=show-Bzi2_Qes.js.map