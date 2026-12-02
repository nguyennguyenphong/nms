import { Link, useForm } from "@inertiajs/react";
import { Alert, Group, List, Modal, Stack, Text } from "@mantine/core";
import { useState } from "react";
import { n as AdminLayout, r as Icon, t as PageHeader } from "./PageHeader-j1BkaPNM.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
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
					children: cancelLabel
				}), /* @__PURE__ */ jsx(AppButton, {
					color: "red",
					onClick: onConfirm,
					loading,
					children: confirmLabel
				})]
			})]
		})
	});
}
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
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: labels.delete_title,
				breadcrumbs: [
					{ label: labels.admin_area },
					{
						label: labels.title,
						href: urls.index
					},
					{ label: labels.delete_title }
				]
			}), /* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(Alert, {
						color: "red",
						icon: /* @__PURE__ */ jsx(Icon, {
							name: "alertTriangle",
							size: 18
						}),
						title: item.event_category_name,
						children: labels.delete_warning
					}),
					/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsxs(Text, {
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
					}) : /* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						children: labels.delete_empty
					})] }),
					/* @__PURE__ */ jsxs("div", {
						className: "flex flex-wrap justify-end gap-3",
						children: [/* @__PURE__ */ jsx(Link, {
							href: urls.index,
							className: "inline-flex h-9 items-center rounded-md border border-slate-300 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50",
							children: labels.delete_cancel
						}), /* @__PURE__ */ jsx(AppButton, {
							color: "red",
							loading: form.processing,
							onClick: () => setConfirmOpened(true),
							children: labels.delete_confirm
						})]
					})
				]
			}) })]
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

//# sourceMappingURL=delete-4gFCIzQS.js.map