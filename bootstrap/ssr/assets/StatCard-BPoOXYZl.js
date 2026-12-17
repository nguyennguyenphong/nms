import { Group, Skeleton, Stack, Text, ThemeIcon } from "@mantine/core";
import { a as SectionCard } from "./FlashNotifications-X0BYLGMT.js";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/data-display/StatCard.tsx
function StatCard({ label, value, color = "blue", icon, locale: _locale, numberFormatOptions, description, trend, loading = false, iconSize = 42, iconVariant = "light", cardProps, children }) {
	const { formatNumber } = useSystemFormat();
	const formattedValue = typeof value === "string" ? value : formatNumber(value, numberFormatOptions);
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

//# sourceMappingURL=StatCard-BPoOXYZl.js.map