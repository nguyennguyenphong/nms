import { Link, useForm, usePage } from "@inertiajs/react";
import { Stack } from "@mantine/core";
import { IconArrowLeft, IconMailForward } from "@tabler/icons-react";
import { t as AuthPageLayout } from "./AuthPageLayout-BtciFh8t.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/admin/auth/forgot-password.tsx
function ForgotPasswordPage() {
	const { admin, translations } = usePage().props;
	const { forgot_password: forgotPassword } = translations.admin;
	const form = useForm({ email: "" });
	function submit(event) {
		event.preventDefault();
		form.post(admin.routes.authForgotPasswordPost);
	}
	return /* @__PURE__ */ jsx(AuthPageLayout, {
		eyebrow: forgotPassword.eyebrow,
		title: forgotPassword.title,
		description: forgotPassword.description,
		children: /* @__PURE__ */ jsx("form", {
			onSubmit: submit,
			children: /* @__PURE__ */ jsxs(Stack, {
				gap: "md",
				children: [
					/* @__PURE__ */ jsx(TextField, {
						label: forgotPassword.email,
						type: "email",
						placeholder: forgotPassword.email_placeholder,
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
						children: [/* @__PURE__ */ jsx(IconArrowLeft, { size: 16 }), forgotPassword.back_to_login]
					}),
					/* @__PURE__ */ jsx(AppButton, {
						type: "submit",
						fullWidth: true,
						loading: form.processing,
						rightSection: /* @__PURE__ */ jsx(IconMailForward, { size: 18 }),
						children: forgotPassword.send_otp
					})
				]
			})
		})
	});
}
export { ForgotPasswordPage as default };

//# sourceMappingURL=forgot-password-BIdXot-Z.js.map