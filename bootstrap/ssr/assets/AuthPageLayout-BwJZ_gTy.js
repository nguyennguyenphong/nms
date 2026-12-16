import { Head, usePage } from "@inertiajs/react";
import { Center, Container, Group, Stack, ThemeIcon } from "@mantine/core";
import { a as SectionCard, i as AppText, n as LanguageSwitcher, r as AppTitle, s as Icon, t as FlashNotifications } from "./FlashNotifications-X0BYLGMT.js";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/auth/components/AuthPageLayout.tsx
function AuthPageLayout({ eyebrow, title, description, children }) {
	const { admin, locale, localeOptions } = usePage().props;
	const { t } = useTranslation();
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
								label: t("layout.header.language")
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
										children: /* @__PURE__ */ jsx(Icon, {
											name: "shieldCheck",
											size: 26,
											stroke: 1.8
										})
									}), /* @__PURE__ */ jsxs("div", { children: [/* @__PURE__ */ jsx(AppText, {
										fw: 700,
										size: "lg",
										children: "NMS"
									}), /* @__PURE__ */ jsx(AppText, {
										c: "dimmed",
										size: "sm",
										children: t("layout.header.system")
									})] })]
								}),
								/* @__PURE__ */ jsxs(Stack, {
									gap: 6,
									children: [
										eyebrow && /* @__PURE__ */ jsx(AppText, {
											c: "blue",
											size: "xs",
											fw: 700,
											tt: "uppercase",
											children: eyebrow
										}),
										/* @__PURE__ */ jsx(AppTitle, {
											order: 1,
											size: "h2",
											children: title
										}),
										/* @__PURE__ */ jsx(AppText, {
											c: "dimmed",
											size: "sm",
											children: description
										})
									]
								}),
								children
							]
						}) }),
						/* @__PURE__ */ jsxs(AppText, {
							c: "dimmed",
							ta: "center",
							size: "xs",
							children: [
								"© ",
								(/* @__PURE__ */ new Date()).getFullYear(),
								" NMS. All rights reserved."
							]
						})
					]
				})
			})
		})
	] });
}
export { AuthPageLayout as t };

//# sourceMappingURL=AuthPageLayout-BwJZ_gTy.js.map