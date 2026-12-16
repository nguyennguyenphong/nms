import { IconShieldOff } from "@tabler/icons-react";
import { t as ErrorPageLayout } from "./ErrorPageLayout-BvdDdVd8.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx } from "react/jsx-runtime";
// resources/js/pages/errors/forbidden.tsx
function ForbiddenPage(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(ErrorPageLayout, {
		...props,
		status: 403,
		color: "red",
		icon: /* @__PURE__ */ jsx(IconShieldOff, { size: 32 }),
		headTitle: t("errors.403.headTitle"),
		title: t("errors.403.title"),
		description: t("errors.403.description")
	});
}
export { ForbiddenPage as default };

//# sourceMappingURL=forbidden-BenMf91S.js.map