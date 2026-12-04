import { useForm } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-1mHYHsIp.js";
import { t as AppActions } from "./AppActions-DJL1LArd.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { t as Icon } from "./Icon-CeEcISw5.js";
import { a as SectionCard } from "./LanguageSwitcher-BmUIK2rO.js";
import { t as ConfirmDialog } from "./ConfirmDialog-CG9SEEM-.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event/delete.tsx
function TempleEventDelete({ item, urls }) {
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeEvent() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: "Xóa sự kiện",
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: "Xóa sự kiện",
					description: "Xóa sự kiện không còn cần thiết khỏi hệ thống nhằm duy trì dữ liệu gọn gàng, chính xác và thuận tiện cho công tác quản lý. Trước khi thực hiện, cần kiểm tra và xác nhận thông tin sự kiện được lựa chọn để tránh xóa nhầm dữ liệu. Đối với cơ chế xóa mềm, sự kiện sau khi xóa sẽ được đánh dấu là đã xóa và có thể được khôi phục theo quyền hạn được cấp.",
					breadcrumbs: [
						{ label: "Quản trị" },
						{
							label: "Sự kiện",
							href: urls.index
						},
						{ label: "Xóa dữ liệu" }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "red",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "alertTriangle",
						size: 18
					}),
					title: item.title,
					children: "Bạn có chắc chắn muốn xóa sự kiện này? Dữ liệu sẽ được đưa vào thùng rác (soft delete)."
				}) }),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: urls.index,
						label: "Hủy bỏ"
					},
					save: false,
					delete: {
						show: true,
						label: "Xác nhận xóa",
						loading: form.processing,
						variant: "filled",
						onClick: () => setConfirmOpened(true)
					}
				})
			]
		}), /* @__PURE__ */ jsx(ConfirmDialog, {
			opened: confirmOpened,
			title: "Xác nhận xóa sự kiện",
			message: "Bạn có chắc chắn muốn xóa sự kiện này? Hành động này có thể ảnh hưởng đến dữ liệu hiển thị.",
			confirmLabel: "Xác nhận xóa",
			cancelLabel: "Hủy bỏ",
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeEvent
		})]
	});
}
export { TempleEventDelete as default };

//# sourceMappingURL=delete-QduLHiHq.js.map