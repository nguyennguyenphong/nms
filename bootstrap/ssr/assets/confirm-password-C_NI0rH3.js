import { Link, useForm, usePage } from "@inertiajs/react";
import { PasswordInput, Stack } from "@mantine/core";
import { IconArrowLeft, IconLockCheck } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-BIrkfzWX.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/confirm-password.tsx
function ConfirmPasswordPage() {
	const { admin, translations } = usePage().props;
	const { confirm_password: confirmPassword } = translations.admin;
	const form = useForm({
		password: "",
		password_confirmation: ""
	});
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authConfirmPasswordPost, { onSuccess: () => form.reset() });
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		eyebrow: confirmPassword.eyebrow,
		title: confirmPassword.title,
		description: confirmPassword.description,
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsxs("div", {
						className: "grid gap-4",
						children: [/* @__PURE__ */ jsx(PasswordInput, {
							label: confirmPassword.new_password,
							autoComplete: "new-password",
							minLength: 8,
							required: true,
							value: form.data.password,
							error: form.errors.password,
							onChange: (event) => form.setData("password", event.currentTarget.value)
						}), /* @__PURE__ */ jsx(PasswordInput, {
							label: confirmPassword.confirm_new_password,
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
						children: [/* @__PURE__ */ jsx(IconArrowLeft, { size: 16 }), confirmPassword.back_to_login]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(IconLockCheck, { size: 18 }),
						children: confirmPassword.save
					})
				]
			})
		})
	});
}
export { ConfirmPasswordPage as default };

//# sourceMappingURL=confirm-password-C_NI0rH3.js.map