import { Link, useForm, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { useState } from "react";
import { t as AuthPageLayout } from "./AuthPageLayout-BwJZ_gTy.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TurnstileField } from "./TurnstileField-BJq2TQNI.js";
import { s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/forgot-password.tsx
function ForgotPasswordPage() {
	const { t } = useTranslation();
	const { admin } = usePage().props;
	const [turnstileResetKey, setTurnstileResetKey] = useState(0);
	const form = useForm({
		email: "",
		cf_turnstile_response: ""
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authForgotPasswordPost, { onError: () => setTurnstileResetKey((prev) => prev + 1) });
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
					/* @__PURE__ */ jsx(TurnstileField, {
						error: form.errors.cf_turnstile_response,
						resetKey: turnstileResetKey,
						onTokenChange: (token) => form.setData("cf_turnstile_response", token)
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

//# sourceMappingURL=forgot-password-DBsNAhUa.js.map