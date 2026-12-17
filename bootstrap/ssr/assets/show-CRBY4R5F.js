import { Anchor, Badge, Code, Group, SimpleGrid, Stack, Text } from "@mantine/core";
import { Link, router } from "@inertiajs/react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/security-log/components/SecurityLogDetailView.tsx
function InfoField({ label, value }) {
	return /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
		size: "xs",
		c: "dimmed",
		children: label
	}), /* @__PURE__ */ jsx(Text, {
		size: "sm",
		fw: 500,
		style: { wordBreak: "break-word" },
		children: value ?? "—"
	})] });
}
function JsonBlock({ label, data }) {
	if (data === null || data === void 0 || Array.isArray(data) && data.length === 0 || typeof data === "object" && Object.keys(data).length === 0) return null;
	return /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
		size: "xs",
		c: "dimmed",
		mb: 4,
		children: label
	}), /* @__PURE__ */ jsx(Code, {
		block: true,
		style: {
			maxHeight: 320,
			overflow: "auto"
		},
		children: JSON.stringify(data, null, 2)
	})] });
}
var STATUS_COLORS = {
	success: "green",
	failed: "red",
	suspicious: "orange"
};
function SecurityLogDetailView({ item, backUrl }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsxs(Stack, {
		gap: "md",
		children: [
			/* @__PURE__ */ jsx(FeedbackAlert, {
				color: "blue",
				icon: /* @__PURE__ */ jsx(Icon, {
					name: "infoCircle",
					size: 18
				}),
				title: t("securityLog.readOnlyNoticeTitle"),
				children: t("securityLog.readOnlyNotice")
			}),
			/* @__PURE__ */ jsxs(SectionCard, {
				title: t("cards.securityLogOverview"),
				description: t("cards.securityLogOverviewDescription"),
				children: [/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2,
						md: 4
					},
					spacing: "md",
					children: [
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.id"),
							value: `#${item.id}`
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.createdAt"),
							value: item.created_at || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.targetAccount"),
							value: item.target_account || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.actor"),
							value: item.user_show_url && item.username_snapshot ? /* @__PURE__ */ jsx(Anchor, {
								component: Link,
								href: item.user_show_url,
								size: "sm",
								children: item.username_snapshot
							}) : item.username_snapshot || t("securityLog.fields.systemActor")
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.role"),
							value: item.role_code_snapshot || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.eventType"),
							value: /* @__PURE__ */ jsx(Badge, {
								variant: "light",
								color: "indigo",
								size: "sm",
								children: item.event_type
							})
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.severity"),
							value: /* @__PURE__ */ jsx(Badge, {
								variant: "outline",
								color: "indigo",
								size: "sm",
								children: item.severity
							})
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.status"),
							value: /* @__PURE__ */ jsx(Badge, {
								variant: "light",
								color: STATUS_COLORS[item.status] ?? "gray",
								size: "sm",
								children: t(`securityLog.statuses.${item.status}`)
							})
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.module"),
							value: item.module
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.action"),
							value: item.action || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.tableName"),
							value: item.table_name || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.recordId"),
							value: item.record_id ? `#${item.record_id}` : "—"
						})
					]
				}), item.target_summary || item.description ? /* @__PURE__ */ jsxs(Stack, {
					gap: "xs",
					mt: "md",
					children: [item.target_summary ? /* @__PURE__ */ jsx(InfoField, {
						label: t("securityLog.fields.targetSummary"),
						value: item.target_summary
					}) : null, item.description ? /* @__PURE__ */ jsx(InfoField, {
						label: t("securityLog.fields.description"),
						value: item.description
					}) : null]
				}) : null]
			}),
			/* @__PURE__ */ jsxs(SectionCard, {
				title: t("cards.securityLogContext"),
				description: t("cards.securityLogContextDescription"),
				children: [/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2,
						md: 3
					},
					spacing: "md",
					children: [
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.ipAddress"),
							value: item.ip_address || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.location"),
							value: item.location || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.clientType"),
							value: item.client_type || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.method"),
							value: item.method || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.statusCode"),
							value: item.status_code ?? "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.durationMs"),
							value: item.duration_ms !== null ? `${item.duration_ms} ms` : "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.url"),
							value: item.url || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.requestId"),
							value: item.request_id || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.traceId"),
							value: item.trace_id || "—"
						})
					]
				}), item.user_agent ? /* @__PURE__ */ jsx(Stack, {
					mt: "md",
					children: /* @__PURE__ */ jsx(InfoField, {
						label: t("securityLog.fields.userAgent"),
						value: item.user_agent
					})
				}) : null]
			}),
			item.changed_fields && item.changed_fields.length > 0 || item.old_data || item.new_data || item.diff_data ? /* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.securityLogChanges"),
				description: t("cards.securityLogChangesDescription"),
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [
						item.changed_fields && item.changed_fields.length > 0 ? /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							mb: 6,
							children: t("securityLog.fields.changedFields")
						}), /* @__PURE__ */ jsx(Group, {
							gap: "xs",
							wrap: "wrap",
							children: item.changed_fields.map((field) => /* @__PURE__ */ jsx(Badge, {
								variant: "light",
								color: "teal",
								size: "sm",
								children: field
							}, field))
						})] }) : null,
						/* @__PURE__ */ jsxs(SimpleGrid, {
							cols: {
								base: 1,
								md: 2
							},
							spacing: "md",
							children: [/* @__PURE__ */ jsx(JsonBlock, {
								label: t("securityLog.fields.oldData"),
								data: item.old_data
							}), /* @__PURE__ */ jsx(JsonBlock, {
								label: t("securityLog.fields.newData"),
								data: item.new_data
							})]
						}),
						/* @__PURE__ */ jsx(JsonBlock, {
							label: t("securityLog.fields.diffData"),
							data: item.diff_data
						})
					]
				})
			}) : null,
			item.query_params || item.metadata || item.error_message || item.stack_trace ? /* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.securityLogMetadata"),
				description: t("cards.securityLogMetadataDescription"),
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [
						item.error_message ? /* @__PURE__ */ jsx(InfoField, {
							label: t("securityLog.fields.errorMessage"),
							value: item.error_message
						}) : null,
						/* @__PURE__ */ jsx(JsonBlock, {
							label: t("securityLog.fields.queryParams"),
							data: item.query_params
						}),
						/* @__PURE__ */ jsx(JsonBlock, {
							label: t("securityLog.fields.metadata"),
							data: item.metadata
						}),
						item.stack_trace ? /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							mb: 4,
							children: t("securityLog.fields.stackTrace")
						}), /* @__PURE__ */ jsx(Code, {
							block: true,
							style: {
								maxHeight: 280,
								overflow: "auto"
							},
							children: item.stack_trace
						})] }) : null
					]
				})
			}) : null,
			/* @__PURE__ */ jsx(AppActions, {
				back: {
					label: t("actions.backToList"),
					onClick: () => router.visit(backUrl)
				},
				save: false,
				delete: false,
				scrollTopLabel: t("actions.scrollToTop")
			})
		]
	});
}
// resources/js/pages/admin/security-log/show.tsx
function SecurityLogShow({ item, urls }) {
	const { t } = useTranslation();
	const label = `#${item.id} - ${item.event_type}`;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: label,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.securityLogDetailTitle"),
				description: t("pageHeader.securityLogDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.securityLogs"),
						href: urls.list
					},
					{ label }
				]
			}), /* @__PURE__ */ jsx(SecurityLogDetailView, {
				item,
				backUrl: urls.list
			})]
		})
	});
}
export { SecurityLogShow as default };

//# sourceMappingURL=show-CRBY4R5F.js.map