import { Link, useForm, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { t as AuthPageLayout } from "./AuthPageLayout-VrBMFOVK.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { c as useTranslation, i as Icon } from "./LanguageSwitcher-vm2HBr4h.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/forgot-password.tsx
function ForgotPasswordPage() {
	const { t } = useTranslation();
	const { admin } = usePage().props;
	const form = useForm({ email: "" });
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authForgotPasswordPost);
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		title: t("layout.auth.forgotPasswordTitle"),
		description: t("layout.auth.forgotPasswordDescription"),
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.email"),
						type: "email",
						placeholder: t("input.placeholders.email"),
						autoComplete: "email",
						autoFocus: true,
						required: true,
						value: form.data.email,
						error: form.errors.email,
						onChange: (event) => form.setData("email", event.currentTarget.value)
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
							name: "send",
							size: 18
						}),
						children: t("actions.sendOtp")
					})
				]
			})
		})
	});
}
export { ForgotPasswordPage as default };

//# sourceMappingURL=forgot-password-C6yWiUju.js.map