import { Link, useForm, usePage } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { IconArrowRight } from "@tabler/icons-react";
import { useState } from "react";
import { t as AuthPageLayout } from "./AuthPageLayout-XI73NnKi.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as PasswordField } from "./PasswordField-D6AdtIRe.js";
import { t as TurnstileField } from "./TurnstileField-BJq2TQNI.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/login.tsx
function LoginPage() {
	const { t } = useTranslation();
	const { admin } = usePage().props;
	const [turnstileResetKey, setTurnstileResetKey] = useState(0);
	const form = useForm({
		email: "",
		password: "",
		remember: false,
		cf_turnstile_response: ""
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authLoginPost, { onError: () => setTurnstileResetKey((prev) => prev + 1) });
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		title: t("layout.auth.loginTitle"),
		description: t("layout.auth.loginDescription"),
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: t("input.labels.email"),
						type: "email",
						autoComplete: "username",
						placeholder: t("input.placeholders.email"),
						autoFocus: true,
						required: true,
						value: form.data.email,
						error: form.errors.email,
						onChange: (event) => form.setData("email", event.currentTarget.value)
					}),
					/* @__PURE__ */ jsx(PasswordField, {
						label: t("input.labels.password"),
						placeholder: t("input.placeholders.password"),
						autoComplete: "current-password",
						required: true,
						value: form.data.password,
						error: form.errors.password,
						onChange: (event) => form.setData("password", event.currentTarget.value)
					}),
					/* @__PURE__ */ jsxs(Group, {
						justify: "space-between",
						align: "center",
						children: [/* @__PURE__ */ jsx(CheckboxField, {
							label: t("input.labels.rememberMe"),
							checked: form.data.remember,
							onChange: (event) => form.setData("remember", event.currentTarget.checked)
						}), /* @__PURE__ */ jsx(Link, {
							className: "text-sm font-medium text-blue-700 underline-offset-4 hover:underline",
							href: admin.routes.authForgotPassword,
							children: t("input.labels.forgotPassword")
						})]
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
						rightSection: /* @__PURE__ */ jsx(IconArrowRight, { size: 18 }),
						children: t("actions.login")
					})
				]
			})
		})
	});
}
export { LoginPage as default };

//# sourceMappingURL=login-te6WEaB8.js.map