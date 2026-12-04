import { router, usePage } from "@inertiajs/react";
import { Group, Paper, Select, Skeleton, Stack, Text, Title, createPolymorphicComponent } from "@mantine/core";
import { notifications } from "@mantine/notifications";
import { useEffect, useRef } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { IconLanguage } from "@tabler/icons-react";
// resources/js/shared/ui/layout/SectionCard.tsx
function SectionCard({ title, description, actions, children, padding = "lg", loading = false, skeleton }) {
	return /* @__PURE__ */ jsxs(Paper, {
		withBorder: true,
		radius: "md",
		p: padding,
		className: "bg-white",
		"aria-busy": loading,
		children: [loading && (title || description || actions) ? /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-start",
			mb: "md",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 6,
				w: "65%",
				children: [/* @__PURE__ */ jsx(Skeleton, {
					height: 18,
					width: "45%"
				}), /* @__PURE__ */ jsx(Skeleton, {
					height: 12,
					width: "75%"
				})]
			}), actions && /* @__PURE__ */ jsx(Skeleton, {
				height: 32,
				width: 88,
				radius: "sm"
			})]
		}) : (title || description || actions) && /* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "flex-start",
			mb: "md",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				children: [title && /* @__PURE__ */ jsx(Title, {
					order: 4,
					children: title
				}), description && /* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					children: description
				})]
			}), actions]
		}), loading ? skeleton ?? /* @__PURE__ */ jsxs(Stack, {
			gap: "sm",
			"aria-hidden": "true",
			children: [
				/* @__PURE__ */ jsx(Skeleton, {
					height: 16,
					width: "70%"
				}),
				/* @__PURE__ */ jsx(Skeleton, { height: 12 }),
				/* @__PURE__ */ jsx(Skeleton, {
					height: 12,
					width: "88%"
				})
			]
		}) : children]
	});
}
// resources/js/shared/ui/feedback/FlashNotifications.tsx
var notificationColors = {
	danger: "red",
	error: "red",
	info: "blue",
	success: "green",
	warning: "yellow"
};
function FlashNotifications() {
	const { flash, translations } = usePage().props;
	const lastToast = useRef(null);
	const successTitle = translations.admin.notifications.success;
	const defaultTitle = translations.admin.notifications.default;
	useEffect(() => {
		const toast = flash.toast;
		if (!toast) {
			lastToast.current = null;
			return;
		}
		if (lastToast.current === toast) return;
		lastToast.current = toast;
		notifications.show({
			title: toast.type === "success" ? successTitle : defaultTitle,
			message: toast.message,
			color: notificationColors[toast.type] ?? "blue"
		});
	}, [
		defaultTitle,
		flash.toast,
		successTitle
	]);
	return null;
}
// resources/js/shared/ui/forms/SelectField.tsx
function SelectField(props) {
	return /* @__PURE__ */ jsx(Select, {
		radius: "md",
		size: "sm",
		searchable: true,
		...props
	});
}
// resources/js/shared/ui/typography/AppText.tsx
var variantStyles = {
	body: {
		size: "sm",
		c: "default"
	},
	secondary: {
		size: "sm",
		c: "dimmed"
	},
	muted: {
		size: "xs",
		c: "dimmed"
	},
	label: {
		size: "sm",
		fw: 500
	},
	caption: {
		size: "xs",
		c: "dimmed"
	},
	overline: {
		size: "xs",
		fw: 700,
		tt: "uppercase"
	},
	success: {
		size: "sm",
		c: "green"
	},
	warning: {
		size: "sm",
		c: "orange"
	},
	danger: {
		size: "sm",
		c: "red"
	},
	info: {
		size: "sm",
		c: "blue"
	}
};
var _AppText = ({ children, variant = "body", size, c, fw, tt, ...props }) => {
	const defaults = variantStyles[variant];
	return /* @__PURE__ */ jsx(Text, {
		size: size ?? defaults.size,
		c: c ?? defaults.c,
		fw: fw ?? defaults.fw,
		tt: tt ?? defaults.tt,
		...props,
		children
	});
};
var AppText = createPolymorphicComponent(_AppText);
// resources/js/shared/ui/navigation/LanguageSwitcher.tsx
var LOCALE_FLAGS = {
	vi: "/assets/images/vn.svg",
	zh: "/assets/images/cn.svg",
	en: "/assets/images/uk.svg"
};
function LocaleFlag({ locale }) {
	return /* @__PURE__ */ jsx("img", {
		src: LOCALE_FLAGS[locale],
		alt: locale,
		className: "w-5 h-5 rounded-full object-cover"
	});
}
function LanguageSwitcher({ locale, options, switchUrl, label }) {
	useEffect(() => {
		document.documentElement.lang = locale;
	}, [locale]);
	return /* @__PURE__ */ jsxs(Group, {
		gap: 10,
		wrap: "nowrap",
		children: [
			/* @__PURE__ */ jsx(IconLanguage, {
				"aria-hidden": "true",
				size: 18
			}),
			/* @__PURE__ */ jsx(AppText, {
				size: "sm",
				visibleFrom: "sm",
				children: label
			}),
			/* @__PURE__ */ jsx(SelectField, {
				"aria-label": label,
				allowDeselect: false,
				data: options,
				searchable: false,
				leftSection: /* @__PURE__ */ jsx(LocaleFlag, { locale }),
				leftSectionPointerEvents: "none",
				renderOption: ({ option }) => {
					const selected = options.find((item) => item.value === option.value);
					if (!selected) return option.label;
					return /* @__PURE__ */ jsxs(Group, {
						gap: 8,
						wrap: "nowrap",
						children: [/* @__PURE__ */ jsx(LocaleFlag, { locale: selected.value }), /* @__PURE__ */ jsx("span", { children: option.label })]
					});
				},
				value: locale,
				w: 140,
				onChange: (value) => {
					const selected = options.find((option) => option.value === value);
					if (selected && selected.value !== locale) router.post(switchUrl, { locale: selected.value }, { preserveScroll: true });
				}
			})
		]
	});
}
export { SectionCard as a, FlashNotifications as i, AppText as n, SelectField as r, LanguageSwitcher as t };

//# sourceMappingURL=LanguageSwitcher-BmUIK2rO.js.map