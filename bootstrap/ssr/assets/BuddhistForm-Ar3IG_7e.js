import { router, useForm } from "@inertiajs/react";
import { Anchor, Box, Grid, Group, Image, Modal, SimpleGrid, Stack, TagsInput, Text } from "@mantine/core";
import { useEffect, useRef, useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { a as SectionCard, o as SelectField, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import "./DateField-ttZV8yRr.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as DateField } from "./DateField-g4jhSUNR.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/buddhist/components/BuddhistExportRefugeCardModal/components/RefugeCardBackSide.tsx
function DottedField({ label, value }) {
	return /* @__PURE__ */ jsxs(Group, {
		gap: 4,
		wrap: "nowrap",
		align: "flex-end",
		style: {
			flex: 1,
			minWidth: 0
		},
		children: [/* @__PURE__ */ jsx(Text, {
			size: "9.5px",
			fw: 700,
			c: "#991b1b",
			style: { whiteSpace: "nowrap" },
			children: label
		}), /* @__PURE__ */ jsx(Text, {
			size: "9.5px",
			fw: 700,
			c: "#111827",
			truncate: true,
			style: {
				flex: 1,
				borderBottom: "1px dotted #111827",
				paddingLeft: 3,
				lineHeight: 1.15
			},
			children: value || "\xA0"
		})]
	});
}
function RefugeCardBackSide({ templeName, templeAddress, abbotName, pdfAssets, formData }) {
	const birthYear = formData.date_of_birth ? formData.date_of_birth.slice(0, 4) : "";
	const fullAddress = [
		formData.address,
		formData.ward,
		formData.city
	].filter(Boolean).join(", ");
	const refugeMaster = formData.refuge_master || abbotName || "";
	const bgUrl = pdfAssets?.refugeCardBgUrl ?? "/assets/images/refuge-card-bg.jpg";
	return /* @__PURE__ */ jsx(Box, {
		style: {
			position: "relative",
			width: "100%",
			aspectRatio: "1024 / 722",
			backgroundImage: `url(${bgUrl})`,
			backgroundSize: "100% 100%",
			backgroundRepeat: "no-repeat",
			fontFamily: "'Times New Roman', Times, serif",
			color: "#111827",
			overflow: "hidden"
		},
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: 2,
			style: {
				position: "absolute",
				top: "20.5%",
				left: "12.5%",
				right: "12.5%",
				bottom: "11%"
			},
			children: [
				/* @__PURE__ */ jsxs(Stack, {
					gap: 0,
					align: "center",
					children: [
						/* @__PURE__ */ jsx(Text, {
							size: "9.5px",
							fw: 700,
							c: "#991b1b",
							ta: "center",
							lh: 1.15,
							children: "GIÁO HỘI PHẬT GIÁO VIỆT NAM"
						}),
						/* @__PURE__ */ jsx(Text, {
							size: "12px",
							fw: 800,
							c: "#b91c1c",
							ta: "center",
							lh: 1.15,
							children: templeName
						}),
						/* @__PURE__ */ jsx(Text, {
							size: "8px",
							fw: 700,
							c: "#111827",
							ta: "center",
							lh: 1.15,
							children: templeAddress
						}),
						/* @__PURE__ */ jsx(Text, {
							size: "13px",
							fw: 900,
							c: "#991b1b",
							ta: "center",
							mt: 1,
							lh: 1.15,
							children: "CHỨNG ĐIỆP QUY Y TAM BẢO"
						})
					]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 1,
					mx: "auto",
					maw: "86%",
					mt: 1,
					children: [
						/* @__PURE__ */ jsxs(Text, {
							size: "8.5px",
							c: "#111827",
							lh: 1.2,
							children: [
								/* @__PURE__ */ jsx(Text, {
									span: true,
									fw: 700,
									c: "#991b1b",
									children: "1. QUY Y PHẬT:"
								}),
								" ",
								"Đệ tử nguyện trọn đời tôn thờ Bậc Chánh Giác."
							]
						}),
						/* @__PURE__ */ jsxs(Text, {
							size: "8.5px",
							c: "#111827",
							lh: 1.2,
							children: [
								/* @__PURE__ */ jsx(Text, {
									span: true,
									fw: 700,
									c: "#991b1b",
									children: "2. QUY Y PHÁP:"
								}),
								" ",
								"Đệ tử nguyện trọn đời tôn thờ lời Phật dạy."
							]
						}),
						/* @__PURE__ */ jsxs(Text, {
							size: "8.5px",
							c: "#111827",
							lh: 1.2,
							children: [
								/* @__PURE__ */ jsx(Text, {
									span: true,
									fw: 700,
									c: "#991b1b",
									children: "3. QUY Y TĂNG:"
								}),
								" ",
								"Đệ tử nguyện trọn đời tôn thờ những vị xuất gia tu hành chân chính."
							]
						})
					]
				}),
				/* @__PURE__ */ jsxs(Stack, {
					gap: 2,
					px: "sm",
					mt: 2,
					children: [/* @__PURE__ */ jsxs(Group, {
						gap: "xs",
						wrap: "nowrap",
						children: [
							/* @__PURE__ */ jsx(DottedField, {
								label: "Đệ tử:",
								value: formData.full_name
							}),
							/* @__PURE__ */ jsx(DottedField, {
								label: "Pháp danh:",
								value: formData.dharma_name
							}),
							/* @__PURE__ */ jsx(Box, {
								w: 88,
								children: /* @__PURE__ */ jsx(DottedField, {
									label: "Sinh năm:",
									value: birthYear
								})
							})
						]
					}), /* @__PURE__ */ jsxs(Group, {
						gap: "xs",
						wrap: "nowrap",
						children: [/* @__PURE__ */ jsx(Box, {
							style: {
								flex: 1,
								minWidth: 0
							},
							children: /* @__PURE__ */ jsx(DottedField, {
								label: "Địa chỉ:",
								value: fullAddress
							})
						}), /* @__PURE__ */ jsx(Box, {
							w: 120,
							children: /* @__PURE__ */ jsx(DottedField, {
								label: "Ngày quy y:",
								value: formData.refuge_date
							})
						})]
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: 2,
					spacing: 4,
					mt: 2,
					children: [/* @__PURE__ */ jsxs(Stack, {
						gap: .5,
						align: "center",
						children: [
							/* @__PURE__ */ jsx(Text, {
								size: "8.5px",
								fw: 700,
								c: "#991b1b",
								ta: "center",
								children: "NĂM GIỚI CẤM"
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "1. Không sát nhân, hại vật. 2. Không gian tham trộm cướp."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "3. Không tà dâm. 4. Không nói dối."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "5. Không dùng chất gây say, nghiện"
							})
						]
					}), /* @__PURE__ */ jsxs(Stack, {
						gap: .5,
						align: "center",
						children: [
							/* @__PURE__ */ jsx(Text, {
								size: "8.5px",
								fw: 700,
								c: "#991b1b",
								ta: "center",
								children: "BẢY ĐIỀU NGUYỆN"
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "1. Cố gắng tập ăn chay. 2. Siêng năng học hỏi giáo pháp."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "3. Thường xuyên tọa thiền, lễ phật. 4. Nỗ lực làm việc thiện."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "5. Nguyện Phật hóa gia đình. 6. Nguyện giúp mọi người hiểu Phật pháp."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "7. Nguyện suốt đời giữ đạo."
							})
						]
					})]
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "8px",
					fw: 700,
					c: "#b91c1c",
					ta: "center",
					mt: 1,
					lh: 1.15,
					children: "XIN NGUYỆN TRỌN ĐỜI QUY Y TAM BẢO, THỌ TRÌ NĂM GIỚI CẤM VÀ BẢY ĐIỀU NGUYỆN"
				}),
				/* @__PURE__ */ jsxs(Group, {
					justify: "space-between",
					align: "flex-start",
					px: "xs",
					mt: 1,
					children: [/* @__PURE__ */ jsxs(Stack, {
						gap: 0,
						align: "center",
						style: { flex: 1 },
						children: [
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "Cúi xin mười phương Phật, chư Bồ tát, Thánh hiền."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "Đem chánh pháp thiêng liêng, sáng soi nghìn thế giới."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "Cho chúng con mãi mãi, dù sinh về nơi đâu."
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "7.2px",
								fw: 600,
								c: "#111827",
								ta: "center",
								lh: 1.2,
								children: "Đều gặp Pháp nhiệm màu, để nương theo tu tập."
							})
						]
					}), /* @__PURE__ */ jsxs(Stack, {
						gap: 2,
						align: "center",
						w: 120,
						children: [/* @__PURE__ */ jsx(Text, {
							size: "8.5px",
							fw: 700,
							c: "#111827",
							ta: "center",
							children: "Bổn sư truyền giới"
						}), /* @__PURE__ */ jsx(Text, {
							size: "8px",
							fw: 700,
							c: "#111827",
							ta: "center",
							mt: "xs",
							children: refugeMaster
						})]
					})]
				})
			]
		})
	});
}
// resources/js/features/admin/buddhist/components/BuddhistExportRefugeCardModal/components/RefugeCardFrame.tsx
function RefugeCardFrame({ children }) {
	return /* @__PURE__ */ jsx(Box, {
		p: 6,
		style: {
			backgroundColor: "#fde8b2",
			border: "3px solid #991b1b",
			aspectRatio: "1024 / 722",
			width: "100%",
			fontFamily: "'Times New Roman', Times, serif"
		},
		children: /* @__PURE__ */ jsx(Box, {
			style: {
				border: "1.5px solid #c99a49",
				backgroundColor: "#fef5da",
				height: "100%",
				fontFamily: "'Times New Roman', Times, serif"
			},
			children
		})
	});
}
// resources/js/features/admin/buddhist/components/BuddhistExportRefugeCardModal/components/RefugeCardFrontSide.tsx
function RefugeCardFrontSide({ templeName, templeAddress, pdfAssets }) {
	return /* @__PURE__ */ jsx(RefugeCardFrame, { children: /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 2
		},
		spacing: 0,
		style: { height: "100%" },
		children: [/* @__PURE__ */ jsxs(Stack, {
			align: "center",
			justify: "center",
			p: "md",
			gap: "xs",
			style: {
				borderRight: "1.5px solid #c99a49",
				height: "100%"
			},
			children: [pdfAssets?.quanAmImageUrl && /* @__PURE__ */ jsx(Image, {
				src: pdfAssets.quanAmImageUrl,
				alt: "Quan Thế Âm Bồ Tát",
				maw: 200,
				mah: 230,
				fit: "contain"
			}), /* @__PURE__ */ jsx(Text, {
				fw: 700,
				size: "xs",
				c: "#991b1b",
				ta: "center",
				children: "NAM MÔ QUAN THẾ ÂM BỒ TÁT"
			})]
		}), /* @__PURE__ */ jsxs(Stack, {
			align: "center",
			justify: "space-between",
			p: "md",
			gap: "sm",
			style: { height: "100%" },
			children: [
				/* @__PURE__ */ jsx(Text, {
					fw: 700,
					size: "xs",
					c: "#991b1b",
					ta: "center",
					children: "GIÁO HỘI PHẬT GIÁO VIỆT NAM"
				}),
				/* @__PURE__ */ jsxs(Stack, {
					align: "center",
					gap: "sm",
					children: [/* @__PURE__ */ jsx(Text, {
						fw: 800,
						size: "lg",
						c: "#b91c1c",
						ta: "center",
						lh: 1.3,
						children: templeName
					}), pdfAssets?.templeLogoUrl && /* @__PURE__ */ jsx(Image, {
						src: pdfAssets.templeLogoUrl,
						alt: templeName,
						maw: 90,
						mah: 90,
						fit: "contain"
					})]
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					fw: 700,
					c: "#111827",
					ta: "center",
					children: templeAddress
				})
			]
		})]
	}) });
}
// resources/js/features/admin/buddhist/components/BuddhistExportRefugeCardModal/BuddhistExportRefugeCardModal.tsx
function BuddhistExportRefugeCardModal({ opened, onClose, templeInfo, pdfAssets, formData, exportRefugeCardUrl }) {
	const { t } = useTranslation();
	const templeName = (templeInfo?.name?.trim() || "Chùa Long Khánh").toUpperCase();
	const templeAddress = templeInfo?.address?.trim() || "Địa chỉ nơi thờ tự đang được cập nhật";
	const abbotName = templeInfo?.contact_person?.trim() || "";
	function handleConfirmExport() {
		window.open(exportRefugeCardUrl, "_blank", "noopener,noreferrer");
		onClose();
		window.setTimeout(() => {
			router.reload({ only: ["item"] });
		}, 800);
	}
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose,
		title: t("buddhist.exportRefugeCardModalTitle"),
		size: "min(1200px, 95vw)",
		centered: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						lg: 2
					},
					spacing: "md",
					children: [/* @__PURE__ */ jsxs(Stack, {
						gap: "xs",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							fw: 600,
							c: "dimmed",
							tt: "uppercase",
							children: "Mặt trước (Bìa ngoài — Khổ A5 / 1/2 A4)"
						}), /* @__PURE__ */ jsx(RefugeCardFrontSide, {
							templeName,
							templeAddress,
							pdfAssets
						})]
					}), /* @__PURE__ */ jsxs(Stack, {
						gap: "xs",
						children: [/* @__PURE__ */ jsx(Text, {
							size: "xs",
							fw: 600,
							c: "dimmed",
							tt: "uppercase",
							children: "Mặt sau (Chứng nhận Quy y — Khổ A5 / 1/2 A4)"
						}), /* @__PURE__ */ jsx(RefugeCardBackSide, {
							templeName,
							templeAddress,
							abbotName,
							pdfAssets,
							formData
						})]
					})]
				}),
				/* @__PURE__ */ jsx(Text, {
					size: "xs",
					c: "dimmed",
					children: t("buddhist.exportRefugeCardHint")
				}),
				/* @__PURE__ */ jsxs(Group, {
					justify: "flex-end",
					gap: "sm",
					children: [/* @__PURE__ */ jsx(AppButton, {
						variant: "default",
						onClick: onClose,
						children: t("actions.cancel")
					}), /* @__PURE__ */ jsx(AppButton, {
						color: "teal",
						leftSection: /* @__PURE__ */ jsx(Icon, {
							name: "fileText",
							size: 16
						}),
						onClick: handleConfirmExport,
						children: t("buddhist.confirmExportRefugeCard")
					})]
				})
			]
		})
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/components/BuddhistContactSkillsSection.tsx
function BuddhistContactSkillsSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.buddhistContactSkills"),
		description: t("cards.buddhistContactSkillsDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.city"),
					placeholder: t("buddhist.cityPlaceholder"),
					maxLength: 100,
					value: value.city,
					error: errors.city,
					onChange: (event) => onChange("city", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.ward"),
					placeholder: t("buddhist.wardPlaceholder"),
					maxLength: 100,
					value: value.ward,
					error: errors.ward,
					onChange: (event) => onChange("ward", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TextareaField, {
					label: t("buddhist.address"),
					placeholder: t("buddhist.addressPlaceholder"),
					maxLength: 2e3,
					rows: 2,
					value: value.address,
					error: errors.address,
					onChange: (event) => onChange("address", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.occupation"),
					placeholder: t("buddhist.occupationPlaceholder"),
					maxLength: 255,
					value: value.occupation,
					error: errors.occupation,
					onChange: (event) => onChange("occupation", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.educationLevel"),
					placeholder: t("buddhist.educationLevelPlaceholder"),
					maxLength: 100,
					value: value.education_level,
					error: errors.education_level,
					onChange: (event) => onChange("education_level", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(TagsInput, {
					label: t("buddhist.volunteerSkills"),
					placeholder: t("buddhist.volunteerSkillsPlaceholder"),
					value: value.volunteer_skills,
					error: errors.volunteer_skills,
					clearable: true,
					onChange: (nextValue) => onChange("volunteer_skills", nextValue)
				})
			})
		] })
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/components/BuddhistInformationSection.tsx
function BuddhistInformationSection({ value, errors, users, genders, buddhistId, searchUsersUrl, onChange }) {
	const { t } = useTranslation();
	const [remoteUsers, setRemoteUsers] = useState(null);
	const [userSearch, setUserSearch] = useState("");
	const [loadingUsers, setLoadingUsers] = useState(false);
	const abortRef = useRef(null);
	const hasSearchedRef = useRef(false);
	const userOptions = remoteUsers ?? users;
	useEffect(() => {
		if (!searchUsersUrl) return;
		const trimmed = userSearch.trim();
		if (trimmed === "" && !hasSearchedRef.current) return;
		hasSearchedRef.current = true;
		const timer = window.setTimeout(async () => {
			abortRef.current?.abort();
			const controller = new AbortController();
			abortRef.current = controller;
			setLoadingUsers(true);
			try {
				const url = new URL(searchUsersUrl, window.location.origin);
				if (trimmed !== "") url.searchParams.set("search", trimmed);
				if (value.user_id) url.searchParams.set("selectedUserId", value.user_id);
				if (buddhistId) url.searchParams.set("excludeBuddhistId", String(buddhistId));
				const response = await fetch(url.toString(), {
					headers: { Accept: "application/json" },
					signal: controller.signal
				});
				if (!response.ok) return;
				const fetched = (await response.json()).data ?? [];
				setRemoteUsers((prev) => {
					const source = prev ?? users;
					const selected = value.user_id ? source.find((option) => option.value === value.user_id) : void 0;
					if (selected && !fetched.some((option) => option.value === selected.value)) return [selected, ...fetched];
					return fetched;
				});
			} catch (error) {
				if (error.name !== "AbortError") console.error("Failed to search users:", error);
			} finally {
				if (abortRef.current === controller) setLoadingUsers(false);
			}
		}, 300);
		return () => {
			window.clearTimeout(timer);
		};
	}, [
		userSearch,
		searchUsersUrl,
		buddhistId,
		users,
		value.user_id
	]);
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.buddhistInformation"),
		description: t("cards.buddhistInformationDescription"),
		children: /* @__PURE__ */ jsxs(Grid, { children: [
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					autoFocus: true,
					required: true,
					label: t("buddhist.fullName"),
					placeholder: t("buddhist.fullNamePlaceholder"),
					maxLength: 255,
					value: value.full_name,
					error: errors.full_name,
					onChange: (event) => onChange("full_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(TextField, {
					label: t("buddhist.dharmaName"),
					placeholder: t("buddhist.dharmaNamePlaceholder"),
					maxLength: 100,
					value: value.dharma_name,
					error: errors.dharma_name,
					onChange: (event) => onChange("dharma_name", event.currentTarget.value)
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 6
				},
				children: /* @__PURE__ */ jsx(AppCombobox, {
					required: true,
					label: t("buddhist.userId"),
					placeholder: t("buddhist.userIdPlaceholder"),
					data: userOptions,
					value: value.user_id || null,
					error: errors.user_id,
					searchable: true,
					clearable: true,
					loading: loadingUsers,
					searchValue: userSearch,
					onSearchChange: setUserSearch,
					onChange: (nextValue) => onChange("user_id", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 3
				},
				children: /* @__PURE__ */ jsx(SelectField, {
					label: t("buddhist.gender"),
					placeholder: t("buddhist.genderPlaceholder"),
					data: genders,
					value: value.gender || null,
					error: errors.gender,
					clearable: true,
					onChange: (nextValue) => onChange("gender", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: {
					base: 12,
					md: 3
				},
				children: /* @__PURE__ */ jsx(DateField, {
					mode: "date",
					clearable: true,
					label: t("buddhist.dateOfBirth"),
					placeholder: t("buddhist.dateOfBirthPlaceholder"),
					value: value.date_of_birth || null,
					error: errors.date_of_birth,
					datePickerProps: { maxDate: /* @__PURE__ */ new Date() },
					onChange: (nextValue) => onChange("date_of_birth", nextValue ?? "")
				})
			}),
			/* @__PURE__ */ jsx(Grid.Col, {
				span: 12,
				children: /* @__PURE__ */ jsx(SwitchField, {
					label: t("buddhist.memberStatus"),
					description: t("buddhist.memberStatusDescription"),
					checked: value.member_status,
					error: errors.member_status,
					onChange: (event) => onChange("member_status", event.currentTarget.checked)
				})
			})
		] })
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/components/BuddhistRefugeSection.tsx
function resolveQualificationHref(path) {
	if (path.startsWith("http://") || path.startsWith("https://") || path.startsWith("/")) return path;
	return `/${path}`;
}
function BuddhistRefugeSection({ value, errors, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("cards.buddhistRefuge"),
		description: t("cards.buddhistRefugeDescription"),
		children: /* @__PURE__ */ jsx(Stack, {
			gap: "md",
			children: /* @__PURE__ */ jsxs(Grid, { children: [
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsx(SwitchField, {
						label: t("buddhist.hasTakenRefuge"),
						description: t("buddhist.hasTakenRefugeDescription"),
						checked: value.has_taken_refuge,
						error: errors.has_taken_refuge,
						onChange: (event) => onChange("has_taken_refuge", event.currentTarget.checked)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(DateField, {
						mode: "date",
						required: value.has_taken_refuge,
						clearable: true,
						label: t("buddhist.refugeDate"),
						placeholder: t("buddhist.refugeDatePlaceholder"),
						value: value.refuge_date || null,
						error: errors.refuge_date,
						datePickerProps: { maxDate: /* @__PURE__ */ new Date() },
						onChange: (nextValue) => onChange("refuge_date", nextValue ?? "")
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("buddhist.refugeMaster"),
						placeholder: t("buddhist.refugeMasterPlaceholder"),
						maxLength: 255,
						value: value.refuge_master,
						error: errors.refuge_master,
						onChange: (event) => onChange("refuge_master", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: {
						base: 12,
						md: 4
					},
					children: /* @__PURE__ */ jsx(TextField, {
						label: t("buddhist.refugeCertificateNumber"),
						placeholder: t("buddhist.refugeCertificateNumberPlaceholder"),
						maxLength: 50,
						value: value.refuge_certificate_number,
						error: errors.refuge_certificate_number,
						onChange: (event) => onChange("refuge_certificate_number", event.currentTarget.value)
					})
				}),
				/* @__PURE__ */ jsx(Grid.Col, {
					span: 12,
					children: /* @__PURE__ */ jsxs(Stack, {
						gap: 4,
						children: [/* @__PURE__ */ jsx(TextField, {
							label: t("buddhist.urlQualification"),
							placeholder: t("buddhist.urlQualificationPlaceholder"),
							maxLength: 255,
							value: value.url_qualification,
							error: errors.url_qualification,
							onChange: (event) => onChange("url_qualification", event.currentTarget.value)
						}), value.url_qualification && /* @__PURE__ */ jsx(Anchor, {
							href: resolveQualificationHref(value.url_qualification),
							target: "_blank",
							rel: "noopener noreferrer",
							size: "sm",
							children: t("buddhist.viewRefugeCard")
						})]
					})
				})
			] })
		})
	});
}
// resources/js/features/admin/buddhist/components/BuddhistForm/utils/getBuddhistFormData.ts
function getBuddhistFormData(item) {
	return {
		user_id: item?.user_id ? String(item.user_id) : "",
		dharma_name: item?.dharma_name ?? "",
		full_name: item?.full_name ?? "",
		date_of_birth: item?.date_of_birth ?? "",
		gender: item?.gender ?? "",
		address: item?.address ?? "",
		city: item?.city ?? "",
		ward: item?.ward ?? "",
		has_taken_refuge: item?.has_taken_refuge ?? false,
		refuge_date: item?.refuge_date ?? "",
		refuge_master: item?.refuge_master ?? "",
		refuge_certificate_number: item?.refuge_certificate_number ?? "",
		occupation: item?.occupation ?? "",
		education_level: item?.education_level ?? "",
		volunteer_skills: item?.volunteer_skills ?? [],
		url_qualification: item?.url_qualification ?? "",
		member_status: item?.member_status ?? true
	};
}
function serializeBuddhistFormData(data, isUpdate) {
	const payload = {
		user_id: data.user_id ? Number(data.user_id) : null,
		dharma_name: data.dharma_name || null,
		full_name: data.full_name,
		date_of_birth: data.date_of_birth || null,
		gender: data.gender || null,
		address: data.address || null,
		city: data.city || null,
		ward: data.ward || null,
		has_taken_refuge: data.has_taken_refuge ? 1 : 0,
		refuge_date: data.refuge_date || null,
		refuge_master: data.refuge_master || null,
		refuge_certificate_number: data.refuge_certificate_number || null,
		occupation: data.occupation || null,
		education_level: data.education_level || null,
		volunteer_skills: data.volunteer_skills,
		url_qualification: data.url_qualification || null,
		member_status: data.member_status ? 1 : 0
	};
	if (isUpdate) payload._method = "put";
	return payload;
}
// resources/js/features/admin/buddhist/components/BuddhistForm/hooks/useBuddhistForm.ts
function useBuddhistForm({ item, actionUrl }) {
	const form = useForm(getBuddhistFormData(item));
	const { setData, setDefaults, transform } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		transform((data) => serializeBuddhistFormData(data, Boolean(itemRef.current)));
	}, [transform]);
	useEffect(() => {
		const currentItem = itemRef.current;
		if (!currentItem) return;
		const latestData = getBuddhistFormData(currentItem);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item?.updated_at,
		item?.url_qualification,
		setData,
		setDefaults
	]);
	function submit(event) {
		event.preventDefault();
		form.post(actionUrl, { preserveScroll: true });
	}
	return {
		form,
		submit
	};
}
// resources/js/features/admin/buddhist/components/BuddhistForm/BuddhistForm.tsx
function BuddhistForm({ item, templeInfo, pdfAssets, users, genders, actionUrl, cancelUrl, exportRefugeCardUrl, deleteConfirmationUrl, searchUsersUrl }) {
	const { t } = useTranslation();
	const [exportModalOpen, setExportModalOpen] = useState(false);
	const { form, submit } = useBuddhistForm({
		item,
		actionUrl
	});
	const canExportRefugeCard = Boolean(item && exportRefugeCardUrl) && form.data.has_taken_refuge && Boolean(form.data.refuge_date);
	return /* @__PURE__ */ jsxs("form", {
		onSubmit: submit,
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(BuddhistInformationSection, {
					value: form.data,
					errors: form.errors,
					users,
					genders,
					buddhistId: item?.id,
					searchUsersUrl,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(BuddhistRefugeSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(BuddhistContactSkillsSection, {
					value: form.data,
					errors: form.errors,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						label: t("actions.cancel"),
						onClick: () => router.visit(cancelUrl)
					},
					delete: deleteConfirmationUrl ? {
						label: t("actions.delete"),
						onClick: () => router.visit(deleteConfirmationUrl)
					} : false,
					exportPdf: canExportRefugeCard ? {
						show: true,
						onClick: () => setExportModalOpen(true),
						label: t("buddhist.exportRefugeCard")
					} : false,
					save: {
						loading: form.processing,
						label: t("actions.save")
					},
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		}), item && exportRefugeCardUrl && /* @__PURE__ */ jsx(BuddhistExportRefugeCardModal, {
			opened: exportModalOpen,
			onClose: () => setExportModalOpen(false),
			templeInfo,
			pdfAssets,
			formData: form.data,
			exportRefugeCardUrl
		})]
	});
}
export { BuddhistForm as t };

//# sourceMappingURL=BuddhistForm-Ar3IG_7e.js.map