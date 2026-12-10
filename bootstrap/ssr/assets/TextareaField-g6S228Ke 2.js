import { Text, Textarea } from "@mantine/core";
import { jsx, jsxs } from "react/jsx-runtime";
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
export { TextareaField as t };

//# sourceMappingURL=TextareaField-g6S228Ke.js.map