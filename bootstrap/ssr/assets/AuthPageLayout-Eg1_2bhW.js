import { Head } from "@inertiajs/react";
import { Badge, Group, List, Paper, Stack, Text, ThemeIcon, Title } from "@mantine/core";
import { IconCheck, IconShieldCheck } from "@tabler/icons-react";
import { t as FlashNotifications } from "./FlashNotifications-sSSN-yUh.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/auth/components/AuthPageLayout.tsx
var securityPoints = [
	"Bảo vệ quyền truy cập vào hệ thống quản trị.",
	"Xác minh danh tính bằng mã OTP gửi qua email.",
	"Quản lý nội dung và hoạt động Phật sự tập trung."
];
function AuthPageLayout({ eyebrow, title, description, children }) {
	return /* @__PURE__ */ jsxs(Fragment, { children: [
		/* @__PURE__ */ jsx(Head, { title }),
		/* @__PURE__ */ jsx(FlashNotifications, {}),
		/* @__PURE__ */ jsx("main", {
			className: "min-h-screen bg-slate-50",
			children: /* @__PURE__ */ jsxs("div", {
				className: "mx-auto grid min-h-screen max-w-7xl grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(24rem,0.9fr)]",
				children: [/* @__PURE__ */ jsx("section", {
					className: "flex items-center justify-center px-5 py-10 sm:px-8 lg:py-14",
					children: /* @__PURE__ */ jsxs("div", {
						className: "w-full max-w-lg",
						children: [
							/* @__PURE__ */ jsxs(Group, {
								gap: "sm",
								mb: "xl",
								children: [/* @__PURE__ */ jsx(ThemeIcon, {
									size: 46,
									radius: "lg",
									color: "blue",
									variant: "light",
									children: /* @__PURE__ */ jsx(IconShieldCheck, {
										size: 26,
										stroke: 1.8
									})
								}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Text, {
									fw: 700,
									size: "lg",
									children: "NMS"
								}), /* @__PURE__ */ jsx(Text, {
									c: "dimmed",
									size: "sm",
									children: "Hệ thống quản trị"
								})] })]
							}),
							/* @__PURE__ */ jsx(Paper, {
								withBorder: true,
								radius: "xl",
								p: {
									base: "lg",
									sm: "xl"
								},
								shadow: "sm",
								children: /* @__PURE__ */ jsxs(Stack, {
									gap: "lg",
									children: [
										/* @__PURE__ */ jsx(Badge, {
											color: "blue",
											variant: "light",
											w: "fit-content",
											children: eyebrow
										}),
										/* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(Title, {
											order: 1,
											size: "h2",
											children: title
										}), /* @__PURE__ */ jsx(Text, {
											c: "dimmed",
											mt: 6,
											children: description
										})] }),
										children
									]
								})
							}),
							/* @__PURE__ */ jsxs(Text, {
								c: "dimmed",
								ta: "center",
								size: "xs",
								mt: "lg",
								children: [
									"© ",
									(/* @__PURE__ */ new Date()).getFullYear(),
									" NMS. Hệ thống quản trị Chùa Long Khánh."
								]
							})
						]
					})
				}), /* @__PURE__ */ jsxs("aside", {
					className: "relative hidden overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 px-10 py-14 text-white lg:flex lg:items-center xl:px-16",
					children: [
						/* @__PURE__ */ jsx("div", { className: "pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full border border-white/10" }),
						/* @__PURE__ */ jsx("div", { className: "pointer-events-none absolute -bottom-36 -left-20 h-96 w-96 rounded-full border border-white/10" }),
						/* @__PURE__ */ jsxs(Stack, {
							className: "relative max-w-lg",
							gap: "xl",
							children: [
								/* @__PURE__ */ jsx(ThemeIcon, {
									size: 58,
									radius: "xl",
									color: "blue",
									variant: "light",
									children: /* @__PURE__ */ jsx(IconShieldCheck, {
										size: 32,
										stroke: 1.7
									})
								}),
								/* @__PURE__ */ jsxs("div", { children: [
									/* @__PURE__ */ jsx(Text, {
										c: "blue.2",
										fw: 600,
										size: "sm",
										tt: "uppercase",
										children: "Không gian quản trị an toàn"
									}),
									/* @__PURE__ */ jsx(Title, {
										order: 2,
										mt: "sm",
										c: "white",
										children: "Tiếp nối hành trình lan tỏa Phật pháp."
									}),
									/* @__PURE__ */ jsx(Text, {
										c: "gray.4",
										mt: "md",
										lh: 1.7,
										children: "Bảo mật tài khoản và duy trì kết nối với các hoạt động của Chùa Long Khánh."
									})
								] }),
								/* @__PURE__ */ jsx(List, {
									spacing: "md",
									icon: /* @__PURE__ */ jsx(ThemeIcon, {
										size: 22,
										radius: "xl",
										color: "teal",
										variant: "light",
										children: /* @__PURE__ */ jsx(IconCheck, { size: 14 })
									}),
									children: securityPoints.map((point) => /* @__PURE__ */ jsx(List.Item, { children: /* @__PURE__ */ jsx(Text, {
										c: "gray.3",
										size: "sm",
										children: point
									}) }, point))
								}),
								/* @__PURE__ */ jsxs(Group, {
									gap: "sm",
									children: [
										/* @__PURE__ */ jsx(Badge, {
											color: "blue",
											variant: "light",
											children: "Bảo mật"
										}),
										/* @__PURE__ */ jsx(Badge, {
											color: "teal",
											variant: "light",
											children: "Email OTP"
										}),
										/* @__PURE__ */ jsx(Badge, {
											color: "gray",
											variant: "light",
											children: "Quản trị"
										})
									]
								})
							]
						})
					]
				})]
			})
		})
	] });
}
export { AuthPageLayout as t };

//# sourceMappingURL=AuthPageLayout-Eg1_2bhW.js.map