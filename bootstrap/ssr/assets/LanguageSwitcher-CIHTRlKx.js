import { router, usePage } from "@inertiajs/react";
import { Group, Select, Text } from "@mantine/core";
import { notifications } from "@mantine/notifications";
import { useEffect } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { IconLanguage } from "@tabler/icons-react";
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
	useEffect(() => {
		const toast = flash.toast;
		if (!toast) return;
		notifications.show({
			title: toast.type === "success" ? translations.admin.notifications.success : translations.admin.notifications.default,
			message: toast.message,
			color: notificationColors[toast.type] ?? "blue"
		});
	}, [flash.toast]);
	return null;
}
// resources/js/shared/ui/navigation/LanguageSwitcher.tsx
function LocaleFlag({ locale }) {
	if (locale === "vi") return /* @__PURE__ */ jsxs("svg", {
		"aria-hidden": "true",
		focusable: "false",
		height: "14",
		viewBox: "0 0 30 20",
		width: "21",
		children: [/* @__PURE__ */ jsx("rect", {
			fill: "#da251d",
			height: "20",
			width: "30"
		}), /* @__PURE__ */ jsx("path", {
			d: "m15 4.2 1.55 4.75h5l-4.05 2.94 1.55 4.76L15 13.7l-4.05 2.95 1.55-4.76-4.05-2.94h5z",
			fill: "#ff0"
		})]
	});
	if (locale === "zh") return /* @__PURE__ */ jsxs("svg", {
		"aria-hidden": "true",
		focusable: "false",
		height: "14",
		viewBox: "0 0 30 20",
		width: "21",
		children: [
			/* @__PURE__ */ jsx("rect", {
				fill: "#de2910",
				height: "20",
				width: "30"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "m7 2.3 1.16 3.55h3.74L8.87 8.04l1.16 3.56L7 9.4l-3.03 2.2 1.16-3.56-3.03-2.2h3.74z",
				fill: "#ffde00"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "m13.5 2.2.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02zM16.8 5.1l.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02zM16.7 9.2l.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02zM13.3 12l.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02z",
				fill: "#ffde00"
			})
		]
	});
	return /* @__PURE__ */ jsxs("svg", {
		"aria-hidden": "true",
		focusable: "false",
		height: "14",
		viewBox: "0 0 30 20",
		width: "21",
		children: [
			/* @__PURE__ */ jsx("rect", {
				fill: "#012169",
				height: "20",
				width: "30"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "m0 0 30 20M30 0 0 20",
				stroke: "#fff",
				strokeWidth: "4"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "m0 0 30 20M30 0 0 20",
				stroke: "#c8102e",
				strokeWidth: "1.5"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M15 0v20M0 10h30",
				stroke: "#fff",
				strokeWidth: "7"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M15 0v20M0 10h30",
				stroke: "#c8102e",
				strokeWidth: "3.5"
			})
		]
	});
}
function LanguageSwitcher({ locale, options, switchUrl, label }) {
	useEffect(() => {
		document.documentElement.lang = locale;
	}, [locale]);
	return /* @__PURE__ */ jsxs(Group, {
		gap: 6,
		wrap: "nowrap",
		children: [
			/* @__PURE__ */ jsx(IconLanguage, {
				"aria-hidden": "true",
				size: 18
			}),
			/* @__PURE__ */ jsx(Text, {
				size: "sm",
				visibleFrom: "sm",
				children: label
			}),
			/* @__PURE__ */ jsx(Select, {
				"aria-label": label,
				allowDeselect: false,
				data: options,
				renderOption: ({ option }) => {
					const selected = options.find((item) => item.value === option.value);
					if (!selected) return option.label;
					return /* @__PURE__ */ jsxs(Group, {
						gap: 8,
						wrap: "nowrap",
						children: [/* @__PURE__ */ jsx(LocaleFlag, { locale: selected.value }), /* @__PURE__ */ jsx("span", { children: option.label })]
					});
				},
				size: "sm",
				value: locale,
				w: 142,
				onChange: (value) => {
					const selected = options.find((option) => option.value === value);
					if (selected && selected.value !== locale) router.post(switchUrl, { locale: selected.value }, { preserveScroll: true });
				}
			})
		]
	});
}
export { FlashNotifications as n, LanguageSwitcher as t };

//# sourceMappingURL=LanguageSwitcher-CIHTRlKx.js.map