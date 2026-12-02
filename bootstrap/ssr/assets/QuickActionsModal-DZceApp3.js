import { Avatar, Group, Modal, Stack, Text } from "@mantine/core";
import { Link } from "@inertiajs/react";
import { r as Icon } from "./PageHeader-j1BkaPNM.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/QuickActionsModal.tsx
var actionIcons = {
	history: {
		color: "blue",
		icon: "clock"
	},
	abbot: {
		color: "green",
		icon: "abbot"
	},
	event: {
		color: "yellow",
		icon: "calendarEvent"
	},
	news: {
		color: "grape",
		icon: "article"
	},
	scripture: {
		color: "red",
		icon: "book"
	},
	user: {
		color: "teal",
		icon: "user"
	}
};
function QuickActionsModal({ actions, opened, onClose }) {
	return /* @__PURE__ */ jsx(Modal, {
		centered: true,
		onClose,
		opened,
		size: "sm",
		title: "Truy cập nhanh",
		children: /* @__PURE__ */ jsx(Stack, {
			gap: 0,
			children: actions.map((action) => {
				const { color, icon } = actionIcons[action.key];
				return /* @__PURE__ */ jsxs(Link, {
					className: "flex items-center justify-between gap-3 border-b border-slate-100 px-2 py-3 text-slate-800 no-underline transition-colors last:border-b-0 hover:bg-slate-50",
					href: action.href,
					onClick: onClose,
					children: [/* @__PURE__ */ jsxs(Group, {
						gap: "sm",
						wrap: "nowrap",
						children: [/* @__PURE__ */ jsx(Avatar, {
							color,
							variant: "light",
							radius: "md",
							size: "sm",
							children: /* @__PURE__ */ jsx(Icon, {
								name: icon,
								size: 16
							})
						}), /* @__PURE__ */ jsx(Text, {
							size: "sm",
							fw: 500,
							children: action.label
						})]
					}), /* @__PURE__ */ jsx(Icon, {
						name: "arrowRight",
						size: 16,
						className: "shrink-0 text-slate-400"
					})]
				}, action.key);
			})
		})
	});
}
export { QuickActionsModal as default };

//# sourceMappingURL=QuickActionsModal-DZceApp3.js.map