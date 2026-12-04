import { Group, Modal, Stack, Text } from "@mantine/core";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as Icon } from "./Icon-Dltiz0vo.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/overlays/ConfirmDialog.tsx
function ConfirmDialog({ opened, title, message, confirmLabel = "Xác nhận", cancelLabel = "Hủy", loading = false, onConfirm, onClose }) {
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose,
		title,
		centered: true,
		size: "sm",
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(Text, {
				size: "sm",
				c: "dimmed",
				children: message
			}), /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				children: [/* @__PURE__ */ jsx(AppButton, {
					variant: "default",
					onClick: onClose,
					disabled: loading,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "circleX",
						size: 16
					}),
					children: cancelLabel
				}), /* @__PURE__ */ jsx(AppButton, {
					color: "red",
					onClick: onConfirm,
					loading,
					leftSection: /* @__PURE__ */ jsx(Icon, {
						name: "trash",
						size: 16
					}),
					children: confirmLabel
				})]
			})]
		})
	});
}
export { ConfirmDialog as t };

//# sourceMappingURL=ConfirmDialog-CddRc2Hq.js.map