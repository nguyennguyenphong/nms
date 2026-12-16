import { Anchor, Badge, Code, Group, SimpleGrid, Stack, Text } from "@mantine/core";
import { Link, router } from "@inertiajs/react";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
import { t as FeedbackAlert } from "./FeedbackAlert-C_p5mOAW.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { n as AdminLayout, t as PageHeader } from "./PageHeader-B4b1xugy.js";
// resources/js/features/admin/activity-log/components/ActivityLogDetailView.tsx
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
function ActivityLogDetailView({ item, backUrl }) {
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
				title: t("activityLog.readOnlyNoticeTitle"),
				children: t("activityLog.readOnlyNotice")
			}),
			/* @__PURE__ */ jsxs(SectionCard, {
				title: t("cards.activityLogOverview"),
				description: t("cards.activityLogOverviewDescription"),
				children: [/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2,
						md: 4
					},
					spacing: "md",
					children: [
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.id"),
							value: `#${item.id}`
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.createdAt"),
							value: item.created_at || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.actor"),
							value: item.user_show_url && item.username_snapshot ? /* @__PURE__ */ jsx(Anchor, {
								component: Link,
								href: item.user_show_url,
								size: "sm",
								children: item.username_snapshot
							}) : item.username_snapshot || t("activityLog.fields.systemActor")
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.role"),
							value: item.role_code_snapshot || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.module"),
							value: item.module
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.action"),
							value: /* @__PURE__ */ jsx(Badge, {
								variant: "light",
								color: "blue",
								size: "sm",
								children: item.action
							})
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.severity"),
							value: /* @__PURE__ */ jsx(Badge, {
								variant: "outline",
								color: "indigo",
								size: "sm",
								children: item.severity
							})
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.status"),
							value: /* @__PURE__ */ jsx(Badge, {
								variant: "light",
								color: item.status === "success" ? "green" : "red",
								size: "sm",
								children: item.status === "success" ? t("activityLog.statuses.success") : t("activityLog.statuses.failed")
							})
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.tableName"),
							value: item.table_name || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.recordId"),
							value: item.record_id ? `#${item.record_id}` : "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.modelName"),
							value: item.model_name || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.isSecurityEvent"),
							value: item.is_security_event ? t("activityLog.fields.yes") : t("activityLog.fields.no")
						})
					]
				}), item.target_summary || item.description ? /* @__PURE__ */ jsxs(Stack, {
					gap: "xs",
					mt: "md",
					children: [item.target_summary ? /* @__PURE__ */ jsx(InfoField, {
						label: t("activityLog.fields.targetSummary"),
						value: item.target_summary
					}) : null, item.description ? /* @__PURE__ */ jsx(InfoField, {
						label: t("activityLog.fields.description"),
						value: item.description
					}) : null]
				}) : null]
			}),
			/* @__PURE__ */ jsxs(SectionCard, {
				title: t("cards.activityLogContext"),
				description: t("cards.activityLogContextDescription"),
				children: [/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2,
						md: 3
					},
					spacing: "md",
					children: [
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.ipAddress"),
							value: item.ip_address || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.clientType"),
							value: item.client_type || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.durationMs"),
							value: item.duration_ms !== null ? `${item.duration_ms} ms` : "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.method"),
							value: item.method || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.statusCode"),
							value: item.status_code ?? "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.url"),
							value: item.url || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.requestId"),
							value: item.request_id || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.traceId"),
							value: item.trace_id || "—"
						}),
						/* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.spanId"),
							value: item.span_id || "—"
						})
					]
				}), item.user_agent ? /* @__PURE__ */ jsx(Stack, {
					mt: "md",
					children: /* @__PURE__ */ jsx(InfoField, {
						label: t("activityLog.fields.userAgent"),
						value: item.user_agent
					})
				}) : null]
			}),
			item.changed_fields && item.changed_fields.length > 0 || item.old_values || item.new_values || item.diff_data ? /* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.activityLogChanges"),
				description: t("cards.activityLogChangesDescription"),
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [
						item.changed_fields && item.changed_fields.length > 0 ? /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							mb: 6,
							children: t("activityLog.fields.changedFields")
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
								label: t("activityLog.fields.oldValues"),
								data: item.old_values
							}), /* @__PURE__ */ jsx(JsonBlock, {
								label: t("activityLog.fields.newValues"),
								data: item.new_values
							})]
						}),
						/* @__PURE__ */ jsx(JsonBlock, {
							label: t("activityLog.fields.diffData"),
							data: item.diff_data
						})
					]
				})
			}) : null,
			item.query_params || item.metadata || item.error_message || item.stack_trace ? /* @__PURE__ */ jsx(SectionCard, {
				title: t("cards.activityLogMetadata"),
				description: t("cards.activityLogMetadataDescription"),
				children: /* @__PURE__ */ jsxs(Stack, {
					gap: "md",
					children: [
						item.error_message ? /* @__PURE__ */ jsx(InfoField, {
							label: t("activityLog.fields.errorMessage"),
							value: item.error_message
						}) : null,
						/* @__PURE__ */ jsx(JsonBlock, {
							label: t("activityLog.fields.queryParams"),
							data: item.query_params
						}),
						/* @__PURE__ */ jsx(JsonBlock, {
							label: t("activityLog.fields.metadata"),
							data: item.metadata
						}),
						item.stack_trace ? /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							c: "dimmed",
							mb: 4,
							children: t("activityLog.fields.stackTrace")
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
// resources/js/pages/admin/activity-log/show.tsx
function ActivityLogShow({ item, urls }) {
	const { t } = useTranslation();
	const label = `#${item.id} - ${item.module}.${item.action}`;
	return /* @__PURE__ */ jsx(AdminLayout, {
		title: label,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsx(PageHeader, {
				title: t("pageHeader.activityLogDetailTitle"),
				description: t("pageHeader.activityLogDetailDescription"),
				breadcrumbs: [
					{ label: t("pageHeader.breadcrumbs.dashboard") },
					{
						label: t("pageHeader.breadcrumbs.activityLogs"),
						href: urls.index
					},
					{ label }
				]
			}), /* @__PURE__ */ jsx(ActivityLogDetailView, {
				item,
				backUrl: urls.index
			})]
		})
	});
}
export { ActivityLogShow as default };

//# sourceMappingURL=show-Uh72I07N.js.map