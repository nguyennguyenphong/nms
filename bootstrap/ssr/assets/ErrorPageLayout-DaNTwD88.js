import { Head, router } from "@inertiajs/react";
import { Group, Stack, Text, Title } from "@mantine/core";
import { IconArrowLeft, IconHome, IconLayoutDashboard, IconLogin } from "@tabler/icons-react";
import { useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
import { n as useTranslation } from "../ssr.js";
import { t as AppButton } from "./AppButton-BB_1XIsg.js";
// resources/js/features/errors/components/BuddhistErrorArtwork.tsx
function BuddhistErrorArtwork({ status }) {
	return /* @__PURE__ */ jsxs("div", {
		className: "relative mx-auto flex h-40 w-52 items-center justify-center select-none",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("div", { className: "animate-halo-breathe pointer-events-none absolute inset-4 rounded-full bg-[#C69C53]/12 blur-2xl dark:bg-[#C69C53]/10" }), renderArtwork(status)]
	});
}
function renderArtwork(status) {
	switch (status) {
		case 401: return /* @__PURE__ */ jsx(VietnameseTempleGateSvg, {});
		case 403: return /* @__PURE__ */ jsx(LotusDharmaWheelSvg, {});
		case 404: return /* @__PURE__ */ jsx(VietnameseLotusSvg, {});
		case 405: return /* @__PURE__ */ jsx(VietnameseTempleBellSvg, {});
		case 429: return /* @__PURE__ */ jsx(BronzeIncenseCenserSvg, {});
		case 500: return /* @__PURE__ */ jsx(CeladonKintsugiBowlSvg, {});
	}
}
/** 401: Cổng Tam Quan mái đao cong Việt Nam */
function VietnameseTempleGateSvg() {
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 220 160",
		className: "relative h-full w-full",
		fill: "none",
		children: [
			/* @__PURE__ */ jsx("circle", {
				cx: "110",
				cy: "84",
				r: "62",
				className: "animate-halo-breathe origin-center stroke-[#C69C53]/35",
				strokeWidth: "1",
				strokeDasharray: "3 5"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M44 46 Q110 34 176 46 Q164 52 156 54 H64 Q56 52 44 46 Z",
				className: "fill-[#8B5E34]/90 stroke-[#6B4423] dark:fill-[#B0834F]/85 dark:stroke-[#D9B37C]",
				strokeWidth: "1.5",
				strokeLinejoin: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M26 66 Q110 52 194 66 Q180 73 170 75 H50 Q40 73 26 66 Z",
				className: "fill-[#744C28]/90 stroke-[#5A391C] dark:fill-[#9C703E]/85 dark:stroke-[#D9B37C]",
				strokeWidth: "1.5",
				strokeLinejoin: "round"
			}),
			/* @__PURE__ */ jsx("circle", {
				cx: "110",
				cy: "30",
				r: "4",
				className: "fill-[#C69C53]"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M110 22 V26",
				className: "stroke-[#C69C53]",
				strokeWidth: "1.5",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("rect", {
				x: "62",
				y: "75",
				width: "7",
				height: "58",
				rx: "1.5",
				className: "fill-[#6B4423] dark:fill-[#9C703E]"
			}),
			/* @__PURE__ */ jsx("rect", {
				x: "151",
				y: "75",
				width: "7",
				height: "58",
				rx: "1.5",
				className: "fill-[#6B4423] dark:fill-[#9C703E]"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M84 133 V95 C84 82 136 82 136 95 V133",
				className: "fill-[#FAF5EA] stroke-[#8B5E34] dark:fill-[#1F1B16] dark:stroke-[#C69C53]",
				strokeWidth: "2"
			}),
			/* @__PURE__ */ jsxs("g", {
				className: "animate-bell-sway",
				style: { transformOrigin: "110px 85px" },
				children: [
					/* @__PURE__ */ jsx("line", {
						x1: "110",
						y1: "85",
						x2: "110",
						y2: "95",
						className: "stroke-[#8B5E34] dark:stroke-[#C69C53]",
						strokeWidth: "1.2"
					}),
					/* @__PURE__ */ jsx("ellipse", {
						cx: "110",
						cy: "103",
						rx: "8",
						ry: "10",
						className: "fill-[#C69C53]/25 stroke-[#B6863E]",
						strokeWidth: "1.5"
					}),
					/* @__PURE__ */ jsx("circle", {
						cx: "110",
						cy: "103",
						r: "3",
						className: "animate-pulse fill-[#D4A44C]"
					})
				]
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M40 133 H180",
				className: "stroke-[#8B5E34]/60 dark:stroke-[#C69C53]/45",
				strokeWidth: "2.5",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M32 138 H188",
				className: "stroke-[#8B5E34]/35 dark:stroke-[#C69C53]/25",
				strokeWidth: "1.5",
				strokeLinecap: "round"
			})
		]
	});
}
/** 403: Pháp Luân viền cánh sen trang nghiêm */
function LotusDharmaWheelSvg() {
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 220 160",
		className: "relative h-full w-full",
		fill: "none",
		children: [
			/* @__PURE__ */ jsx("circle", {
				cx: "110",
				cy: "80",
				r: "60",
				className: "animate-halo-breathe origin-center stroke-[#C69C53]/35",
				strokeWidth: "1",
				strokeDasharray: "3 5"
			}),
			/* @__PURE__ */ jsxs("g", {
				className: "animate-dharma-spin",
				style: { transformOrigin: "110px 80px" },
				children: [
					/* @__PURE__ */ jsx("circle", {
						cx: "110",
						cy: "80",
						r: "44",
						className: "stroke-[#9E6B3B] dark:stroke-[#D4A85E]",
						strokeWidth: "2.5"
					}),
					/* @__PURE__ */ jsx("circle", {
						cx: "110",
						cy: "80",
						r: "38",
						className: "stroke-[#C69C53]/55",
						strokeWidth: "1"
					}),
					/* @__PURE__ */ jsx("circle", {
						cx: "110",
						cy: "80",
						r: "13",
						className: "fill-[#C69C53]/20 stroke-[#9E6B3B] dark:stroke-[#D4A85E]",
						strokeWidth: "2"
					}),
					[
						0,
						45,
						90,
						135,
						180,
						225,
						270,
						315
					].map((deg) => /* @__PURE__ */ jsxs("g", {
						transform: `rotate(${deg} 110 80)`,
						children: [/* @__PURE__ */ jsx("line", {
							x1: "110",
							y1: "67",
							x2: "110",
							y2: "36",
							className: "stroke-[#9E6B3B] dark:stroke-[#D4A85E]",
							strokeWidth: "2",
							strokeLinecap: "round"
						}), /* @__PURE__ */ jsx("circle", {
							cx: "110",
							cy: "31",
							r: "2.2",
							className: "fill-[#C69C53]"
						})]
					}, deg))
				]
			}),
			/* @__PURE__ */ jsx("circle", {
				cx: "110",
				cy: "80",
				r: "4.5",
				className: "fill-[#8B5E34] dark:fill-[#E2BE78]"
			})
		]
	});
}
/** 404: Đóa Hoa Sen thanh tịnh trên mặt nước */
function VietnameseLotusSvg() {
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 220 160",
		className: "relative h-full w-full",
		fill: "none",
		children: [
			/* @__PURE__ */ jsx("ellipse", {
				cx: "110",
				cy: "126",
				rx: "70",
				ry: "9",
				className: "animate-halo-breathe origin-center stroke-[#4A7B6F]/35",
				strokeWidth: "1.2"
			}),
			/* @__PURE__ */ jsx("ellipse", {
				cx: "110",
				cy: "126",
				rx: "46",
				ry: "5.5",
				className: "stroke-[#4A7B6F]/50",
				strokeWidth: "1.2"
			}),
			/* @__PURE__ */ jsxs("g", {
				className: "animate-lotus-float",
				children: [
					/* @__PURE__ */ jsx("path", {
						d: "M110 34 C124 54 124 88 110 108 C96 88 96 54 110 34 Z",
						className: "fill-[#F2D5D7]/90 stroke-[#B56E73] dark:fill-[#9C5C62]/45 dark:stroke-[#DFA5A9]",
						strokeWidth: "1.6"
					}),
					/* @__PURE__ */ jsx("path", {
						d: "M110 108 C90 96 76 70 80 48 C96 60 105 84 110 108 Z",
						className: "fill-[#EBC4C7]/85 stroke-[#B56E73] dark:fill-[#8A4E54]/45 dark:stroke-[#DFA5A9]",
						strokeWidth: "1.6"
					}),
					/* @__PURE__ */ jsx("path", {
						d: "M110 108 C130 96 144 70 140 48 C124 60 115 84 110 108 Z",
						className: "fill-[#EBC4C7]/85 stroke-[#B56E73] dark:fill-[#8A4E54]/45 dark:stroke-[#DFA5A9]",
						strokeWidth: "1.6"
					}),
					/* @__PURE__ */ jsx("path", {
						d: "M110 110 C80 106 58 88 54 68 C74 72 94 90 110 110 Z",
						className: "fill-[#F7E3E5]/85 stroke-[#B56E73] dark:fill-[#764248]/40 dark:stroke-[#DFA5A9]",
						strokeWidth: "1.5"
					}),
					/* @__PURE__ */ jsx("path", {
						d: "M110 110 C140 106 162 88 166 68 C146 72 126 90 110 110 Z",
						className: "fill-[#F7E3E5]/85 stroke-[#B56E73] dark:fill-[#764248]/40 dark:stroke-[#DFA5A9]",
						strokeWidth: "1.5"
					}),
					/* @__PURE__ */ jsx("circle", {
						cx: "110",
						cy: "86",
						r: "3",
						className: "fill-[#C69C53]"
					})
				]
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M68 115 Q110 123 152 115",
				className: "stroke-[#4A7B6F]/75",
				strokeWidth: "2.5",
				strokeLinecap: "round"
			})
		]
	});
}
/** 405: Đại Hồng Chung chùa Việt */
function VietnameseTempleBellSvg() {
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 220 160",
		className: "relative h-full w-full",
		fill: "none",
		children: [
			/* @__PURE__ */ jsx("path", {
				d: "M44 32 H176",
				className: "stroke-[#6B4423] dark:stroke-[#B0834F]",
				strokeWidth: "3.5",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M60 32 L54 44 M160 32 L166 44",
				className: "stroke-[#6B4423]/70 dark:stroke-[#B0834F]/70",
				strokeWidth: "2",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsxs("g", {
				className: "animate-bell-sway",
				style: { transformOrigin: "110px 32px" },
				children: [
					/* @__PURE__ */ jsx("line", {
						x1: "110",
						y1: "32",
						x2: "110",
						y2: "46",
						className: "stroke-[#8B5E34] dark:stroke-[#C69C53]",
						strokeWidth: "2.5"
					}),
					/* @__PURE__ */ jsx("path", {
						d: "M102 46 C102 39 118 39 118 46",
						className: "stroke-[#9E6B3B] dark:stroke-[#D4A85E]",
						strokeWidth: "2.5"
					}),
					/* @__PURE__ */ jsx("path", {
						d: "M80 68 C80 50 140 50 140 68 L150 114 C151 119 148 122 143 122 H77 C72 122 69 119 70 114 L80 68 Z",
						className: "fill-[#C69C53]/15 stroke-[#8B5E34] dark:fill-[#C69C53]/15 dark:stroke-[#D4A85E]",
						strokeWidth: "2"
					}),
					/* @__PURE__ */ jsx("line", {
						x1: "77",
						y1: "86",
						x2: "143",
						y2: "86",
						className: "stroke-[#C69C53]/65",
						strokeWidth: "1.5"
					}),
					/* @__PURE__ */ jsx("line", {
						x1: "73",
						y1: "104",
						x2: "147",
						y2: "104",
						className: "stroke-[#C69C53]/65",
						strokeWidth: "1.5"
					}),
					/* @__PURE__ */ jsx("circle", {
						cx: "110",
						cy: "128",
						r: "4.5",
						className: "fill-[#C69C53]"
					})
				]
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M52 84 C45 92 45 102 52 110",
				className: "animate-pulse stroke-[#C69C53]/55",
				strokeWidth: "1.5",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M168 84 C175 92 175 102 168 110",
				className: "animate-pulse stroke-[#C69C53]/55",
				strokeWidth: "1.5",
				strokeLinecap: "round"
			})
		]
	});
}
/** 429: Lư Trầm Hương đồng cổ */
function BronzeIncenseCenserSvg() {
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 220 160",
		className: "relative h-full w-full",
		fill: "none",
		children: [
			/* @__PURE__ */ jsxs("g", {
				className: "animate-incense-rise",
				children: [/* @__PURE__ */ jsx("path", {
					d: "M102 64 C95 50 107 42 101 26",
					className: "stroke-[#B0834F]/75",
					strokeWidth: "1.6",
					strokeLinecap: "round"
				}), /* @__PURE__ */ jsx("path", {
					d: "M118 62 C125 48 113 38 119 22",
					className: "stroke-[#C69C53]/70",
					strokeWidth: "1.6",
					strokeLinecap: "round"
				})]
			}),
			/* @__PURE__ */ jsx("line", {
				x1: "110",
				y1: "78",
				x2: "110",
				y2: "56",
				className: "stroke-[#6B4423] dark:stroke-[#D4A85E]",
				strokeWidth: "1.8",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("circle", {
				cx: "110",
				cy: "55",
				r: "2.2",
				className: "animate-pulse fill-[#C97848]"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M72 86 C72 116 148 116 148 86 Z",
				className: "fill-[#C69C53]/15 stroke-[#8B5E34] dark:fill-[#C69C53]/15 dark:stroke-[#D4A85E]",
				strokeWidth: "2"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M66 86 H154",
				className: "stroke-[#8B5E34] dark:stroke-[#D4A85E]",
				strokeWidth: "2.5",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M72 90 C61 86 61 75 72 78",
				className: "stroke-[#8B5E34] dark:stroke-[#D4A85E]",
				strokeWidth: "2",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M148 90 C159 86 159 75 148 78",
				className: "stroke-[#8B5E34] dark:stroke-[#D4A85E]",
				strokeWidth: "2",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("path", {
				d: "M88 108 L84 124 M132 108 L136 124 M110 111 V126",
				className: "stroke-[#8B5E34] dark:stroke-[#D4A85E]",
				strokeWidth: "2",
				strokeLinecap: "round"
			}),
			/* @__PURE__ */ jsx("ellipse", {
				cx: "110",
				cy: "130",
				rx: "48",
				ry: "4.5",
				className: "fill-[#C69C53]/15"
			})
		]
	});
}
/** 500: Bát Men Ngọc Kintsugi dát vàng */
function CeladonKintsugiBowlSvg() {
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 220 160",
		className: "relative h-full w-full",
		fill: "none",
		children: [/* @__PURE__ */ jsx("circle", {
			cx: "110",
			cy: "84",
			r: "58",
			className: "animate-halo-breathe origin-center stroke-[#C69C53]/35",
			strokeWidth: "1",
			strokeDasharray: "3 5"
		}), /* @__PURE__ */ jsxs("g", {
			className: "animate-lotus-float",
			children: [
				/* @__PURE__ */ jsx("path", {
					d: "M60 74 C62 116 158 116 160 74 Z",
					className: "fill-[#4A7B6F]/15 stroke-[#4A7B6F] dark:fill-[#4A7B6F]/25 dark:stroke-[#88B5AA]",
					strokeWidth: "2"
				}),
				/* @__PURE__ */ jsx("ellipse", {
					cx: "110",
					cy: "74",
					rx: "50",
					ry: "10",
					className: "fill-[#FAF5EA] stroke-[#4A7B6F] dark:fill-[#1F2926] dark:stroke-[#88B5AA]",
					strokeWidth: "2"
				}),
				/* @__PURE__ */ jsx("path", {
					d: "M94 108 L90 120 H130 L126 108",
					className: "stroke-[#4A7B6F] dark:stroke-[#88B5AA]",
					strokeWidth: "2",
					strokeLinejoin: "round"
				}),
				/* @__PURE__ */ jsx("path", {
					d: "M86 82 L101 95 L95 107",
					className: "animate-pulse stroke-[#C69C53]",
					strokeWidth: "2.2",
					strokeLinecap: "round",
					strokeLinejoin: "round"
				}),
				/* @__PURE__ */ jsx("path", {
					d: "M101 95 L122 88 L135 98",
					className: "animate-pulse stroke-[#C69C53]",
					strokeWidth: "2.2",
					strokeLinecap: "round",
					strokeLinejoin: "round"
				}),
				/* @__PURE__ */ jsx("circle", {
					cx: "110",
					cy: "46",
					r: "3.5",
					className: "animate-pulse fill-[#C69C53]"
				})
			]
		})]
	});
}
// resources/js/features/errors/components/ErrorPageLayout.tsx
function ErrorPageLayout({ status, homeUrl, dashboardUrl, loginUrl, isAdmin, isAuthenticated, requestId, headTitle, title, description, meta, primaryAction }) {
	const { t } = useTranslation();
	const [navigatingKey, setNavigatingKey] = useState(null);
	const canUseDashboard = isAdmin || isAuthenticated;
	const fallbackUrl = canUseDashboard ? dashboardUrl : homeUrl;
	const primaryHref = status === 401 ? loginUrl : fallbackUrl;
	const primaryLabel = status === 401 ? t("errors.actions.login") : canUseDashboard ? t("errors.actions.goDashboard") : t("errors.actions.goHome");
	const primaryIcon = status === 401 ? /* @__PURE__ */ jsx(IconLogin, { size: 17 }) : canUseDashboard ? /* @__PURE__ */ jsx(IconLayoutDashboard, { size: 17 }) : /* @__PURE__ */ jsx(IconHome, { size: 17 });
	const handleGoBack = () => {
		setNavigatingKey("back");
		if (typeof window !== "undefined" && window.history.length > 1) {
			window.history.back();
			return;
		}
		router.visit(fallbackUrl);
	};
	const handleNavigate = (url, key) => {
		setNavigatingKey(key);
		if (status === 401 || !isAdmin) {
			window.location.assign(url);
			return;
		}
		router.visit(url);
	};
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(Head, { title: headTitle }), /* @__PURE__ */ jsxs("main", {
		className: "relative flex min-h-screen items-center justify-center overflow-hidden bg-[#FAF6EE] px-4 py-12 sm:px-8 dark:bg-[#14110E]",
		children: [/* @__PURE__ */ jsx("div", {
			className: "animate-halo-breathe pointer-events-none absolute top-1/2 left-1/2 h-[38rem] w-[38rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#C69C53]/12 blur-3xl dark:bg-[#C69C53]/8",
			"aria-hidden": "true"
		}), /* @__PURE__ */ jsx("div", {
			className: "relative z-10 w-full max-w-3xl",
			children: /* @__PURE__ */ jsx("div", {
				className: "relative rounded-2xl border border-[#D8C39E]/75 bg-[#FFFDF8]/95 p-2 shadow-[0_20px_50px_-15px_rgba(92,64,34,0.12)] backdrop-blur-sm dark:border-[#C69C53]/25 dark:bg-[#1C1814]/95 dark:shadow-black/50",
				children: /* @__PURE__ */ jsxs("div", {
					className: "relative rounded-xl border border-[#E7D8BC]/80 px-6 py-10 sm:px-14 sm:py-12 dark:border-[#C69C53]/15",
					children: [
						/* @__PURE__ */ jsx(CornerOrnament, { position: "top-left" }),
						/* @__PURE__ */ jsx(CornerOrnament, { position: "top-right" }),
						/* @__PURE__ */ jsx(CornerOrnament, { position: "bottom-left" }),
						/* @__PURE__ */ jsx(CornerOrnament, { position: "bottom-right" }),
						/* @__PURE__ */ jsxs(Stack, {
							align: "center",
							gap: "lg",
							ta: "center",
							children: [
								/* @__PURE__ */ jsxs("div", {
									className: "relative flex w-full flex-col items-center",
									children: [
										/* @__PURE__ */ jsx("span", {
											className: "pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 font-serif text-8xl font-semibold tracking-wider text-[#8B5E34]/[0.06] select-none sm:text-[8.5rem] dark:text-[#D4A85E]/[0.06]",
											"aria-hidden": "true",
											children: status
										}),
										/* @__PURE__ */ jsx(BuddhistErrorArtwork, { status }),
										/* @__PURE__ */ jsx("span", {
											className: "mt-1 inline-flex items-center rounded-full border border-[#C69C53]/45 bg-[#F6EBD8]/80 px-4 py-1 text-xs font-semibold tracking-widest whitespace-nowrap text-[#7C5229] uppercase dark:border-[#C69C53]/30 dark:bg-[#2A2218] dark:text-[#DFB978]",
											children: t("errors.labels.errorCode", { code: status })
										})
									]
								}),
								/* @__PURE__ */ jsxs("div", {
									className: "flex w-48 items-center justify-center gap-3 text-[#C69C53]/70",
									"aria-hidden": "true",
									children: [
										/* @__PURE__ */ jsx("span", { className: "h-px flex-1 bg-gradient-to-r from-transparent to-[#C69C53]/60" }),
										/* @__PURE__ */ jsx("span", {
											className: "text-xs",
											children: "☸"
										}),
										/* @__PURE__ */ jsx("span", { className: "h-px flex-1 bg-gradient-to-l from-transparent to-[#C69C53]/60" })
									]
								}),
								/* @__PURE__ */ jsxs("div", {
									className: "w-full max-w-2xl space-y-3",
									children: [/* @__PURE__ */ jsx(Title, {
										order: 1,
										className: "font-serif text-xl font-semibold tracking-tight text-[#3B2818] sm:text-2xl sm:whitespace-nowrap md:text-[1.75rem] dark:text-[#F4EAD8]",
										children: title
									}), /* @__PURE__ */ jsx(Text, {
										size: "md",
										className: "mx-auto max-w-xl leading-relaxed text-[#6E5A47] dark:text-[#B9AA96]",
										children: description
									})]
								}),
								(meta || requestId) && /* @__PURE__ */ jsx("div", {
									className: "w-full max-w-lg rounded-xl border border-[#E7D8BC]/70 bg-[#FAF4E8]/70 px-4 py-2.5 dark:border-[#C69C53]/20 dark:bg-[#241E18]/70",
									children: /* @__PURE__ */ jsxs(Stack, {
										gap: "xs",
										align: "center",
										children: [meta, requestId && /* @__PURE__ */ jsxs(Group, {
											gap: "xs",
											justify: "center",
											wrap: "nowrap",
											children: [/* @__PURE__ */ jsxs(Text, {
												size: "xs",
												className: "whitespace-nowrap text-[#7C6752] dark:text-[#B5A590]",
												children: [t("errors.labels.requestId"), ":"]
											}), /* @__PURE__ */ jsx("code", {
												className: "rounded bg-[#EFE2CB] px-2 py-0.5 font-mono text-xs whitespace-nowrap text-[#5C3D1E] dark:bg-[#32291F] dark:text-[#E2BE78]",
												children: requestId
											})]
										})]
									})
								}),
								/* @__PURE__ */ jsxs(Group, {
									justify: "center",
									gap: "md",
									wrap: "wrap",
									mt: "xs",
									children: [
										/* @__PURE__ */ jsx(AppButton, {
											variant: "default",
											leftSection: /* @__PURE__ */ jsx(IconArrowLeft, { size: 17 }),
											loading: navigatingKey === "back",
											onClick: handleGoBack,
											className: "border-[#D8C39E] bg-[#FAF4E8] whitespace-nowrap text-[#5A3D22] hover:bg-[#F2E5CF] dark:border-[#4A3B2B] dark:bg-[#262019] dark:text-[#E8D8BE]",
											children: t("errors.actions.goBack")
										}),
										primaryAction ?? /* @__PURE__ */ jsx(AppButton, {
											color: "yellow",
											leftSection: primaryIcon,
											loading: navigatingKey === "primary",
											onClick: () => handleNavigate(primaryHref, "primary"),
											className: "bg-[#8B5E34] whitespace-nowrap text-white hover:bg-[#744C28] dark:bg-[#B0834F] dark:text-[#14110E] dark:hover:bg-[#C69C53]",
											children: primaryLabel
										}),
										status === 401 && /* @__PURE__ */ jsx(AppButton, {
											variant: "subtle",
											leftSection: /* @__PURE__ */ jsx(IconHome, { size: 17 }),
											loading: navigatingKey === "secondary",
											onClick: () => handleNavigate(homeUrl, "secondary"),
											className: "whitespace-nowrap text-[#7C5229] hover:bg-[#F4E9D6] dark:text-[#DFB978]",
											children: t("errors.actions.goHome")
										})
									]
								})
							]
						})
					]
				})
			})
		})]
	})] });
}
function CornerOrnament({ position }) {
	const positionClasses = {
		"top-left": "top-2.5 left-2.5",
		"top-right": "top-2.5 right-2.5 rotate-90",
		"bottom-right": "bottom-2.5 right-2.5 rotate-180",
		"bottom-left": "bottom-2.5 left-2.5 -rotate-90"
	}[position];
	return /* @__PURE__ */ jsxs("svg", {
		viewBox: "0 0 24 24",
		className: `pointer-events-none absolute h-5 w-5 text-[#C69C53]/65 ${positionClasses}`,
		fill: "none",
		"aria-hidden": "true",
		children: [/* @__PURE__ */ jsx("path", {
			d: "M2 14 V2 H14",
			stroke: "currentColor",
			strokeWidth: "1.5",
			strokeLinecap: "round"
		}), /* @__PURE__ */ jsx("path", {
			d: "M6 10 V6 H10",
			stroke: "currentColor",
			strokeWidth: "1",
			strokeLinecap: "round"
		})]
	});
}
export { ErrorPageLayout as t };

//# sourceMappingURL=ErrorPageLayout-DaNTwD88.js.map