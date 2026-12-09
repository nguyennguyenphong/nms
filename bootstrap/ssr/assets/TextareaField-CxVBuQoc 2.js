import { NumberInput, Text, Textarea } from "@mantine/core";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/shared/ui/forms/NumberField.tsx
function NumberField(props) {
	return /* @__PURE__ */ jsx(NumberInput, {
		...props,
		radius: "md",
		size: "sm"
	});
}
// resources/js/shared/ui/forms/TextareaField.tsx
function TextareaField(props) {
	const { value, maxLength } = props;
	return /* @__PURE__ */ jsx(Textarea, {
		radius: "md",
		size: "sm",
		autosize: true,
		minRows: 5,
		bottomSection: /* @__PURE__ */ jsxs(Text, {
			size: "xs",
			c: "dimmed",
			children: [
				value ? value.length : 0,
				"/",
				maxLength,
				" characters"
			]
		}),
		...props
	});
}
export { NumberField as n, TextareaField as t };

//# sourceMappingURL=TextareaField-CxVBuQoc.js.map