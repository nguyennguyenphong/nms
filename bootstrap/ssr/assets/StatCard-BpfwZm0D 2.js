import { Group, Skeleton, Stack, Text, ThemeIcon } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/StatCard-SNvM2-Mj.js
import { o as SectionCard } from "./LanguageSwitcher-B5jf4w5O.js";
========
import { s as SectionCard } from "./LanguageSwitcher-D2xrrzH7.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/StatCard-BpfwZm0D 2.js
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/data-display/StatCard.tsx
function formatValue(value, locale, options) {
	if (typeof value === "string") return value;
	return new Intl.NumberFormat(locale, options).format(value);
}
function StatCard({ label, value, color = "blue", icon, locale, numberFormatOptions, description, trend, loading = false, iconSize = 42, iconVariant = "light", cardProps, children }) {
	const formattedValue = formatValue(value, locale ?? "vi-VN", numberFormatOptions);
	return /* @__PURE__ */ jsxs(SectionCard, {
		...cardProps,
		children: [/* @__PURE__ */ jsxs(Group, {
			justify: "space-between",
			align: "center",
			wrap: "nowrap",
			children: [/* @__PURE__ */ jsxs(Stack, {
				gap: 4,
				miw: 0,
				flex: 1,
				children: [
					/* @__PURE__ */ jsx(Text, {
						size: "sm",
						c: "dimmed",
						lineClamp: 1,
						children: label
					}),
					loading ? /* @__PURE__ */ jsx(Skeleton, {
						height: 30,
						width: "60%",
						radius: "sm"
					}) : /* @__PURE__ */ jsx(Text, {
						size: "xl",
						fw: 700,
						className: "tabular-nums",
						lineClamp: 1,
						children: formattedValue
					}),
					description && !loading && /* @__PURE__ */ jsx(Text, {
						size: "xs",
						c: "dimmed",
						children: description
					}),
					trend && !loading && trend
				]
			}), icon && /* @__PURE__ */ jsx(ThemeIcon, {
				size: iconSize,
				radius: "md",
				variant: iconVariant,
				color,
				flex: "none",
				children: icon
			})]
		}), children]
	});
}
export { StatCard as t };

<<<<<<<< HEAD:bootstrap/ssr/assets/StatCard-SNvM2-Mj.js
//# sourceMappingURL=StatCard-SNvM2-Mj.js.map
========
//# sourceMappingURL=StatCard-BpfwZm0D.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/StatCard-BpfwZm0D 2.js
