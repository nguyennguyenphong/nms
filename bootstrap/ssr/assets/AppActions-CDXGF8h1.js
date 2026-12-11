import { router } from "@inertiajs/react";
import { Group, Paper } from "@mantine/core";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
<<<<<<<< HEAD:bootstrap/ssr/assets/AppActions-CDXGF8h1.js
import { s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
import { i as AppTooltip } from "./PageHeader-CSutCkmR.js";
========
import { i as Icon } from "./LanguageSwitcher-gf3Hrzpy.js";
import { i as AppTooltip } from "./PageHeader-BoRCNhXb.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/AppActions-BBw0gmSR.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/actions/AppActions.tsx
function normalizeAction(prop, defaultShow) {
	if (prop === void 0) return { show: defaultShow };
	if (typeof prop === "boolean") return { show: prop };
	return {
		...prop,
		show: prop.show ?? true
	};
}
function AppActions({ back, save, delete: deleteAction, exportPdf, reference, scrollTop, position = "fixed", scrollTopLabel = "Scroll to top", extraLeftActions, extraRightActions, className = "" }) {
	const { t } = useTranslation();
	const backConfig = normalizeAction(back, true);
	const saveConfig = normalizeAction(save, true);
	const deleteConfig = normalizeAction(deleteAction, false);
	const exportPdfConfig = normalizeAction(exportPdf, false);
	const referenceConfig = normalizeAction(reference, false);
	const scrollTopConfig = normalizeAction(scrollTop, true);
	if (!(backConfig.show || saveConfig.show || deleteConfig.show || exportPdfConfig.show || referenceConfig.show || scrollTopConfig.show || Boolean(extraLeftActions) || Boolean(extraRightActions))) return null;
	const positionClass = position === "fixed" ? "fixed right-0 z-40 border-x-0 border-b-0" : position === "sticky" ? "sticky bottom-0 z-30" : "";
	const positionStyle = position === "fixed" ? {
		left: "var(--app-shell-navbar-offset, 0px)",
		bottom: "var(--app-shell-footer-offset, 0px)"
	} : void 0;
	const handleNavigateOrClick = (config, fallback) => {
		if (config.onClick) {
			config.onClick();
			return;
		}
		if (config.href) {
			router.visit(config.href);
			return;
		}
		fallback?.();
	};
	const handleScrollToTop = () => {
		if (scrollTopConfig.onClick) {
			scrollTopConfig.onClick();
			return;
		}
		window.scrollTo({
			top: 0,
			behavior: "smooth"
		});
	};
	return /* @__PURE__ */ jsx(Paper, {
		component: "footer",
		role: "region",
		"aria-label": t("actions.appAction"),
		radius: position === "fixed" ? 0 : "md",
		px: "lg",
		py: "sm",
		shadow: "sm",
		style: positionStyle,
		className: `${positionClass} border-t border-slate-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 dark:bg-dark-7/95 ${className}`.trim(),
		children: /* @__PURE__ */ jsxs("div", {
			className: "flex flex-wrap items-center justify-between gap-3",
			children: [/* @__PURE__ */ jsxs(Group, {
				gap: "sm",
				wrap: "wrap",
				children: [
					backConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: backConfig.type ?? "button",
						variant: backConfig.variant ?? "default",
						color: backConfig.color,
						disabled: backConfig.disabled,
						loading: backConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "arrowLeft",
							size: 16
						}),
						onClick: () => handleNavigateOrClick(backConfig, () => window.history.back()),
						children: backConfig.label
					}),
					saveConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: saveConfig.type ?? "submit",
						form: saveConfig.form,
						variant: saveConfig.variant ?? "filled",
						color: saveConfig.color,
						disabled: saveConfig.disabled,
						loading: saveConfig.loading,
						rightSection: /* @__PURE__ */ jsx(Icon, {
							name: "send",
							size: 16
						}),
						onClick: saveConfig.onClick,
						children: saveConfig.label
					}),
					deleteConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: deleteConfig.type ?? "button",
						variant: deleteConfig.variant ?? "light",
						color: deleteConfig.color ?? "red",
						disabled: deleteConfig.disabled,
						loading: deleteConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 16
						}),
						onClick: () => handleNavigateOrClick(deleteConfig),
						children: deleteConfig.label
					}),
					exportPdfConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: exportPdfConfig.type ?? "button",
						variant: exportPdfConfig.variant ?? "light",
						color: exportPdfConfig.color ?? "teal",
						disabled: exportPdfConfig.disabled,
						loading: exportPdfConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "fileText",
							size: 16
						}),
						onClick: () => {
							if (exportPdfConfig.onClick) {
								exportPdfConfig.onClick();
								return;
							}
							if (exportPdfConfig.href) window.open(exportPdfConfig.href, "_blank", "noopener,noreferrer");
						},
						children: exportPdfConfig.label
					}),
					referenceConfig.show && /* @__PURE__ */ jsx(AppButton, {
						type: referenceConfig.type ?? "button",
						variant: referenceConfig.variant ?? "light",
						color: referenceConfig.color ?? "gray",
						disabled: referenceConfig.disabled,
						loading: referenceConfig.loading,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "link",
							size: 16
						}),
						onClick: () => handleNavigateOrClick(referenceConfig),
						children: referenceConfig.label
					}),
					extraLeftActions
				]
			}), /* @__PURE__ */ jsxs(Group, {
				gap: "sm",
				wrap: "wrap",
				children: [extraRightActions, scrollTopConfig.show && /* @__PURE__ */ jsx(AppTooltip, {
					label: scrollTopConfig.label ?? scrollTopLabel,
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppButton, {
						type: "button",
						variant: scrollTopConfig.variant ?? "subtle",
						color: scrollTopConfig.color ?? "gray",
						disabled: scrollTopConfig.disabled,
						"aria-label": scrollTopConfig.label,
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "arrowUp",
							size: 16
						}),
						onClick: handleScrollToTop,
						children: scrollTopConfig.label ?? scrollTopLabel
					})
				})]
			})]
		})
	});
}
export { AppActions as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/AppActions-CDXGF8h1.js
//# sourceMappingURL=AppActions-CDXGF8h1.js.map
========
//# sourceMappingURL=AppActions-BBw0gmSR.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/AppActions-BBw0gmSR.js
