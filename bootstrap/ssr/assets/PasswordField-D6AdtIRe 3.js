import { PasswordInput } from "@mantine/core";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/ui/forms/PasswordField.tsx
function PasswordField(props) {
	return /* @__PURE__ */ jsx(PasswordInput, {
		...props,
		radius: "md",
		size: "sm",
		minLength: 8,
		maxLength: 20
	});
}
export { PasswordField as t };

//# sourceMappingURL=PasswordField-D6AdtIRe.js.map