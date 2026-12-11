import { Link, useForm, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
<<<<<<<< HEAD:bootstrap/ssr/assets/confirm-password-8SlTmLGK.js
import { t as AuthPageLayout } from "./AuthPageLayout-XI73NnKi.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { s as Icon } from "./LanguageSwitcher-DQKJR_Fh.js";
========
import { t as AuthPageLayout } from "./AuthPageLayout-Dp-aTb_0.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { i as Icon } from "./LanguageSwitcher-gf3Hrzpy.js";
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/confirm-password-DkZxs7pa.js
import { t as PasswordField } from "./PasswordField-D6AdtIRe.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/confirm-password.tsx
function ConfirmPasswordPage() {
	const { t } = useTranslation();
	const { admin } = usePage().props;
	const form = useForm({
		password: "",
		password_confirmation: ""
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authConfirmPasswordPost, { onSuccess: () => form.reset() });
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		title: t("layout.auth.confirmPasswordTitle"),
		description: t("layout.auth.confirmPasswordDescription"),
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsxs("div", {
						className: "grid gap-4",
						children: [/* @__PURE__ */ jsx(PasswordField, {
							label: t("input.labels.confirmPasswordNewPasswordAgain"),
							placeholder: t("input.placeholders.confirmPasswordNewPasswordAgain"),
							autoComplete: "new-password",
							minLength: 8,
							required: true,
							value: form.data.password,
							error: form.errors.password,
							onChange: (event) => form.setData("password", event.currentTarget.value)
						}), /* @__PURE__ */ jsx(PasswordField, {
							label: t("input.labels.confirmPasswordNewPassword"),
							placeholder: t("input.placeholders.confirmPasswordNewPassword"),
							autoComplete: "new-password",
							minLength: 8,
							required: true,
							value: form.data.password_confirmation,
							error: form.errors.password_confirmation,
							onChange: (event) => form.setData("password_confirmation", event.currentTarget.value)
						})]
					}),
					/* @__PURE__ */ jsxs(Link, {
						className: "flex w-fit items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline",
						href: admin.routes.authLogin,
						children: [/* @__PURE__ */ jsx(Icon, {
							name: "arrowLeft",
							size: 16
						}), t("actions.backToLogin")]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(Icon, {
							name: "lockCheck",
							size: 18
						}),
						children: t("actions.save")
					})
				]
			})
		})
	});
}
export { ConfirmPasswordPage as default };

<<<<<<<< HEAD:bootstrap/ssr/assets/confirm-password-8SlTmLGK.js
//# sourceMappingURL=confirm-password-8SlTmLGK.js.map
========
//# sourceMappingURL=confirm-password-DkZxs7pa.js.map
>>>>>>>> 15-enhance-donation-fund-module:bootstrap/ssr/assets/confirm-password-DkZxs7pa.js
