import { Link, useForm, usePage } from "@inertiajs/react";
import { Group, PasswordInput, Stack } from "@mantine/core";
import { IconArrowRight } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-CSZp8KNe.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { jsx, jsxs } from "react/jsx-runtime";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as CheckboxField } from "./CheckboxField-DTc8U9Ry.js";
import { o as useTranslation } from "./AppTitle-ChAKOBWk.js";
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

//# sourceMappingURL=login-P0UKh4Vm.js.map