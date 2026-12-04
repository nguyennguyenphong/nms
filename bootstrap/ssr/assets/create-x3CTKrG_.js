import { router } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { t as EventForm } from "./EventForm-cr_AJ-Gf.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-1mHYHsIp.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as Icon } from "./Icon-CeEcISw5.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/create.tsx
function TempleEventCreate({ categories, eventTypes, urls }) {
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: "Thêm sự kiện",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: "Thêm sự kiện",
				description: "Tạo mới sự kiện và thiết lập đầy đủ các thông tin cần thiết, bao gồm tên sự kiện, danh mục, nội dung mô tả, thời gian tổ chức, địa điểm, hình ảnh và các thông tin liên quan khác. Hỗ trợ chuẩn hóa dữ liệu ngay từ bước khởi tạo, đảm bảo thông tin sự kiện được lưu trữ đầy đủ, chính xác và sẵn sàng cho các hoạt động quản lý, cập nhật và hiển thị trên website.",
				breadcrumbs: [
					{ label: "Quản trị" },
					{
						label: "Sự kiện",
						href: urls.index
					},
					{ label: "Thêm mới" }
				],
				actions: /* @__PURE__ */ jsx(AppButton, {
					onClick: () => router.visit(urls.index),
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "arrowLeft",
						size: 17
					}),
					children: "Quay lại danh sách"
				})
			}), /* @__PURE__ */ jsx(EventForm, {
				categories,
				eventTypes,
				indexUrl: urls.index,
				actionUrl: urls.store
			})]
		})
	});
}
export { TempleEventCreate as default };

//# sourceMappingURL=create-x3CTKrG_.js.map