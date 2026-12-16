import { IconFileUnknown } from "@tabler/icons-react";
import { t as ErrorPageLayout } from "./ErrorPageLayout-BvdDdVd8.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { jsx } from "react/jsx-runtime";
// resources/js/pages/errors/not-found.tsx
function NotFoundPage(props) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(ErrorPageLayout, {
		...props,
		status: 404,
		color: "blue",
		icon: /* @__PURE__ */ jsx(IconFileUnknown, { size: 32 }),
		headTitle: t("errors.404.headTitle"),
		title: t("errors.404.title"),
		description: t("errors.404.description")
	});
}
export { NotFoundPage as default };

//# sourceMappingURL=not-found-DSmQe4mB.js.map