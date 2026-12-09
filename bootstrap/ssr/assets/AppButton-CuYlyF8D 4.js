import { t as InertiaLoadingButtonContext } from "../ssr.js";
import { usePage } from "@inertiajs/react";
import { Button } from "@mantine/core";
import { useContext, useId } from "react";
import { jsx } from "react/jsx-runtime";
// resources/js/shared/i18n/translate.ts
function translate(translations, key, replacements) {
	const value = key.split(".").reduce((current, segment) => {
		if (current === null || typeof current !== "object" || !(segment in current)) return;
		return current[segment];
	}, translations);
	if (typeof value !== "string") return key;
	if (!replacements) return value;
	return value.replace(/:([a-zA-Z_][a-zA-Z0-9_]*)/g, (placeholder, name) => {
		return name in replacements ? String(replacements[name]) : placeholder;
	});
}
// resources/js/shared/i18n/useTranslation.ts
function useTranslation() {
	const { translations } = usePage().props;
	return { t: (key, replacements) => translate(translations.admin, key, replacements) };
}
// resources/js/shared/hooks/useButtonLoading.ts
function useButtonLoading({ loading = false } = {}) {
	const buttonId = useId();
	const activeButtonId = useContext(InertiaLoadingButtonContext);
	return {
		buttonId,
		isLoading: loading || activeButtonId === buttonId,
		buttonAttributes: { "data-inertia-button-id": buttonId }
	};
}
// resources/js/shared/ui/actions/AppButton.tsx
function AppButton({ children, type = "button", loading = false, ...props }) {
	const { isLoading, buttonAttributes } = useButtonLoading({ loading });
	return /* @__PURE__ */ jsx(Button, {
		type,
		radius: "md",
		size: "sm",
		...props,
		...buttonAttributes,
		loading: isLoading,
		children
	});
}
export { useButtonLoading as n, useTranslation as r, AppButton as t };

//# sourceMappingURL=AppButton-CuYlyF8D.js.map