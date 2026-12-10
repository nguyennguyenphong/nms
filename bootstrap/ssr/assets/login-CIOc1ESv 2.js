import { Link, useForm, usePage } from "@inertiajs/react";
import { Group, Stack } from "@mantine/core";
import { IconArrowRight } from "@tabler/icons-react";
<<<<<<<< HEAD:bootstrap/ssr/assets/login-DzH6nNLp.js
import { t as AuthPageLayout } from "./AuthPageLayout-CkrDMV25.js";
========
import { t as AuthPageLayout } from "./AuthPageLayout-BZcyy2tV.js";
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/login-CIOc1ESv 2.js
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as PasswordField } from "./PasswordField-D6AdtIRe.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/login.tsx
function LoginPage() {
	const { t } = useTranslation();
	const { admin } = usePage().props;
	const form = useForm({
		email: "",
		password: "",
		remember: false
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authLoginPost);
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

<<<<<<<< HEAD:bootstrap/ssr/assets/login-DzH6nNLp.js
//# sourceMappingURL=login-DzH6nNLp.js.map
========
//# sourceMappingURL=login-CIOc1ESv.js.map
>>>>>>>> 13-enhance-temple-scripture-module:bootstrap/ssr/assets/login-CIOc1ESv 2.js
