import { useForm } from "@inertiajs/react";
import { List, Stack } from "@mantine/core";
import { useState } from "react";
import { n as AdminLayout, r as ConfirmDialog, t as PageHeader } from "./PageHeader-BhmALGrX.js";
import { t as AppActions } from "./AppActions-SIC2hi31.js";
import { c as SectionCard, r as AppText, s as Icon } from "./AppTitle-ChAKOBWk.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-event-category/delete.tsx
function EventCategoryDelete({ item, events, urls, labels }) {
	const [confirmOpened, setConfirmOpened] = useState(false);
	const form = useForm({});
	function removeCategory() {
		form.delete(urls.delete);
	}
	return /* @__PURE__ */ jsxs(AdminLayout, {
		title: labels.delete_title,
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: labels.delete_title,
					description: labels.delete_description,
					breadcrumbs: [
						{ label: labels.admin_area },
						{
							label: labels.title,
							href: urls.index
						},
						{ label: labels.delete_title }
					]
				}),
				/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [/* @__PURE__ */ jsx(FeedbackAlert, {
						color: "red",
						icon: /* @__PURE__ */ jsx(Icon, {
							name: "alertTriangle",
							size: 18
						}),
						title: item.event_category_name,
						children: labels.delete_warning
					}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(AppText, {
						fw: 600,
						mb: "xs",
						children: [
							labels.delete_events,
							" (",
							events.length,
							")"
						]
					}), events.length > 0 ? /* @__PURE__ */ jsx(List, {
						withPadding: true,
						children: events.map((event) => /* @__PURE__ */ jsx(List.Item, { children: event.title }, event.id))
					}) : /* @__PURE__ */ jsx(AppText, {
						size: "sm",
						c: "dimmed",
						children: labels.delete_empty
					})] })]
				}) }),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: urls.index,
						label: labels.delete_cancel
					},
					save: false,
					delete: {
						show: true,
						label: labels.delete_confirm,
						loading: form.processing,
						variant: "filled",
						onClick: () => setConfirmOpened(true)
					}
				})
			]
		}), /* @__PURE__ */ jsx(ConfirmDialog, {
			opened: confirmOpened,
			title: labels.delete_title,
			message: labels.delete_warning,
			confirmLabel: labels.delete_confirm,
			cancelLabel: labels.delete_cancel,
			loading: form.processing,
			onClose: () => setConfirmOpened(false),
			onConfirm: removeCategory
		})]
	});
}
export { EventCategoryDelete as default };

//# sourceMappingURL=delete-CelEZeOP.js.map