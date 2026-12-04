import { Head, usePage } from "@inertiajs/react";
import { Center, Container, Group, Stack, Text, ThemeIcon, Title } from "@mantine/core";
import { IconShieldCheck } from "@tabler/icons-react";
import { a as SectionCard, i as FlashNotifications, t as LanguageSwitcher } from "./LanguageSwitcher-BmUIK2rO.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/auth/components/AuthPageLayout.tsx
function AuthPageLayout({ eyebrow, title, description, children }) {
	const { admin, locale, localeOptions, translations } = usePage().props;
	const { common, header } = translations.admin;
	return /* @__PURE__ */ jsxs(Fragment, { children: [
		/* @__PURE__ */ jsx(Head, { title }),
		/* @__PURE__ */ jsx(FlashNotifications, {}),
		/* @__PURE__ */ jsx(Center, {
			mih: "100vh",
			p: "md",
			children: /* @__PURE__ */ jsx(Container, {
				size: "xs",
				w: "100%",
				p: 0,
				children: /* @__PURE__ */ jsxs(Stack, {
					w: "100%",
					gap: "md",
					children: [
						/* @__PURE__ */ jsx(Group, {
							justify: "flex-end",
							children: /* @__PURE__ */ jsx(LanguageSwitcher, {
								locale,
								options: localeOptions,
								switchUrl: admin.routes.localeSwitch,
								label: header.language
							})
						}),
						/* @__PURE__ */ jsx(SectionCard, { children: /* @__PURE__ */ jsxs(Stack, {
							gap: "md",
							children: [
								/* @__PURE__ */ jsxs(Group, {
									gap: "sm",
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
										children: common.system
									})] })]
								}),
								/* @__PURE__ */ jsxs(Stack, {
									gap: 6,
									children: [
										eyebrow && /* @__PURE__ */ jsx(Text, {
											c: "blue",
											size: "xs",
											fw: 700,
											tt: "uppercase",
											children: eyebrow
										}),
										/* @__PURE__ */ jsx(Title, {
											order: 1,
											size: "h2",
											children: title
										}),
										/* @__PURE__ */ jsx(Text, {
											c: "dimmed",
											size: "sm",
											children: description
										})
									]
								}),
								children
							]
						}) }),
						/* @__PURE__ */ jsx(Text, {
							c: "dimmed",
							ta: "center",
							size: "xs",
							children: common.footer.replace(":year", String((/* @__PURE__ */ new Date()).getFullYear()))
						})
					]
				})
			})
		})
	] });
}
export { AuthPageLayout as t };

//# sourceMappingURL=AuthPageLayout-BtciFh8t.js.map