import { Head } from "@inertiajs/react";
import { Container, Paper, Stack, Text, ThemeIcon, Title } from "@mantine/core";
import { IconArrowLeft, IconClockExclamation } from "@tabler/icons-react";
import { useState } from "react";
import { t as AppButton } from "./AppButton-Daf4RrJd.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// resources/js/pages/errors/too-many-requests.tsx
function TooManyRequestsPage({ retryAfter }) {
	const [loading, setLoading] = useState(false);
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Head, { title: "Quá nhiều yêu cầu" }), /* @__PURE__ */ jsx("main", {
		className: "flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10",
		children: /* @__PURE__ */ jsx(Container, {
			size: "sm",
			className: "w-full",
			children: /* @__PURE__ */ jsx(Paper, {
				withBorder: true,
				radius: "xl",
				p: {
					base: "lg",
					sm: "xl"
				},
				shadow: "sm",
				children: /* @__PURE__ */ jsxs(Stack, {
					align: "center",
					gap: "md",
					ta: "center",
					children: [
						/* @__PURE__ */ jsx(ThemeIcon, {
							size: 56,
							radius: "xl",
							color: "orange",
							variant: "light",
							children: /* @__PURE__ */ jsx(IconClockExclamation, { size: 30 })
						}),
						/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
							order: 1,
							size: "h2",
							children: "Vui lòng thử lại sau"
						}), /* @__PURE__ */ jsxs(Text, {
							c: "dimmed",
							mt: "sm",
							children: [
								"Bạn đã gửi quá nhiều yêu cầu. Hãy đợi khoảng ",
								retryAfter,
								" giây rồi thử lại."
							]
						})] }),
						/* @__PURE__ */ jsx(AppButton, {
							leftSection: /* @__PURE__ */ jsx(IconArrowLeft, { size: 17 }),
							loading,
							onClick: () => {
								setLoading(true);
								window.history.back();
							},
							children: "Quay lại"
						})
					]
				})
			})
		})
	})] });
}
export { TooManyRequestsPage as default };

//# sourceMappingURL=too-many-requests-DxfAlOaz.js.map