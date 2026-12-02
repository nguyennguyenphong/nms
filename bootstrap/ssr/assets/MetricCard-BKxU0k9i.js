import { Group, Stack, Text, ThemeIcon } from "@mantine/core";
import { r as Icon } from "./PageHeader-j1BkaPNM.js";
import { r as SectionCard } from "./LanguageSwitcher-BjQO-oJJ.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/dashboard/components/MetricCard.tsx
function MetricCard({ label, value, detail, color, icon }) {
	return /* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Group, {
		justify: "space-between",
		align: "flex-start",
		wrap: "nowrap",
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: 6,
			children: [
				/* @__PURE__ */ jsx(Text, {
					size: "sm",
					c: "dimmed",
					fw: 500,
					children: label
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xl",
					fw: 700,
					className: "tabular-nums",
					children: value
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: detail
				})
			]
		}), /* @__PURE__ */ jsx(ThemeIcon, {
			size: 46,
			radius: "md",
			variant: "light",
			color,
			children: /* @__PURE__ */ jsx(Icon, {
				name: icon,
				size: 22,
				stroke: 1.8
			})
		})]
	}) });
}
export { MetricCard as default };

//# sourceMappingURL=MetricCard-BKxU0k9i.js.map