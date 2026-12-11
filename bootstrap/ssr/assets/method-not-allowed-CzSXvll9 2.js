import { Code, Group, Text } from "@mantine/core";
import { IconBan } from "@tabler/icons-react";
import { t as ErrorPageLayout } from "./ErrorPageLayout-CZF0U5zZ.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/errors/method-not-allowed.tsx
function MethodNotAllowedPage({ allowedMethods = [], ...props }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(ErrorPageLayout, {
		...props,
		status: 405,
		color: "grape",
		icon: /* @__PURE__ */ jsx(IconBan, { size: 32 }),
		headTitle: t("errors.405.headTitle"),
		title: t("errors.405.title"),
		description: t("errors.405.description"),
		meta: allowedMethods.length > 0 ? /* @__PURE__ */ jsxs(Group, {
			gap: "xs",
			justify: "center",
			children: [/* @__PURE__ */ jsxs(Text, {
				size: "xs",
				c: "dimmed",
				children: [t("errors.labels.allowedMethods"), ":"]
			}), /* @__PURE__ */ jsx(Code, { children: allowedMethods.join(", ") })]
		}) : void 0
	});
}
export { MethodNotAllowedPage as default };

//# sourceMappingURL=method-not-allowed-CzSXvll9.js.map