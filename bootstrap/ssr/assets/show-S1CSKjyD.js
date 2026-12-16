import { Link, router } from "@inertiajs/react";
import { Anchor, Badge, Box, Grid, Stack, Text } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/temple-notification-log/show.tsx
function DetailField({ label, children }) {
	return /* @__PURE__ */ jsxs(Stack, {
		gap: 4,
		children: [/* @__PURE__ */ jsx(Text, {
			size: "xs",
			fw: 600,
			c: "dimmed",
			children: label
		}), /* @__PURE__ */ jsx(Box, { children })]
	});
}
function TempleNotificationLogShow({ item, urls }) {
	const { t } = useTranslation();
	const displayName = item.recipient_email || item.recipient_phone || `#${item.id}`;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: t("layout.sidebar.showNotificationLogTitle", { name: displayName }),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(PageHeader, {
					title: t("pageHeader.templeNotificationLogTitle"),
					description: t("pageHeader.templeNotificationLogDescription"),
					breadcrumbs: [
						{ label: t("pageHeader.breadcrumbs.dashboard") },
						{
							label: t("pageHeader.breadcrumbs.templeNotificationLog"),
							href: urls.index
						},
						{ label: displayName }
					]
				}),
				item.error_message && /* @__PURE__ */ jsx(FeedbackAlert, {
					color: "red",
					icon: /* @__PURE__ */ jsx(Icon, {
						name: "alertTriangle",
						size: 18
					}),
					title: t("templeNotificationLog.errorMessage"),
					children: item.error_message
				}),
				/* @__PURE__ */ jsx(SectionCard, {
					title: t("cards.logInformation"),
					description: t("cards.logInformationDescription"),
					children: /* @__PURE__ */ jsxs(Grid, { children: [
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 6
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.campaign"),
								children: item.campaign_title && item.campaign_url ? /* @__PURE__ */ jsx(Anchor, {
									component: Link,
									href: item.campaign_url,
									size: "sm",
									fw: 500,
									children: item.campaign_title
								}) : /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.campaign_title || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 6
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.status"),
								children: /* @__PURE__ */ jsx(StatusBadge, {
									status: item.status,
									labels: { [item.status]: item.status_label }
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 6
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.recipientEmail"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.recipient_email || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 6
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.recipientPhone"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.recipient_phone || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 6
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.channel"),
								children: /* @__PURE__ */ jsx(Badge, {
									size: "sm",
									variant: "light",
									color: "indigo",
									children: item.channel_label || item.channel
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								md: 6
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.provider"),
								children: /* @__PURE__ */ jsxs(Text, {
									size: "sm",
									children: [item.provider || "—", item.provider_message_id ? ` (${item.provider_message_id})` : ""]
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.subject"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									fw: 500,
									children: item.subject || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: 12,
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.content"),
								children: /* @__PURE__ */ jsx(Box, {
									p: "sm",
									style: {
										border: "1px solid var(--mantine-color-gray-3)",
										borderRadius: "var(--mantine-radius-md)",
										backgroundColor: "var(--mantine-color-gray-0)"
									},
									children: /* @__PURE__ */ jsx(Text, {
										size: "sm",
										style: { whiteSpace: "pre-wrap" },
										children: item.content || "—"
									})
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								sm: 6,
								md: 3
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.sentAt"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.sent_at || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								sm: 6,
								md: 3
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.deliveredAt"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.delivered_at || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								sm: 6,
								md: 3
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.openedAt"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.opened_at || "—"
								})
							})
						}),
						/* @__PURE__ */ jsx(Grid.Col, {
							span: {
								base: 12,
								sm: 6,
								md: 3
							},
							children: /* @__PURE__ */ jsx(DetailField, {
								label: t("templeNotificationLog.clickedAt"),
								children: /* @__PURE__ */ jsx(Text, {
									size: "sm",
									children: item.clicked_at || "—"
								})
							})
						})
					] })
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: urls.index,
						label: t("actions.back")
					},
					save: false,
					delete: {
						show: true,
						label: t("actions.delete"),
						onClick: () => router.visit(urls.deleteConfirmation)
					}
				})
			]
		})
	});
}
export { TempleNotificationLogShow as default };

//# sourceMappingURL=show-S1CSKjyD.js.map