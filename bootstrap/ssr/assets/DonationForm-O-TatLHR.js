import { usePage } from "@inertiajs/react";
import { Box, Group, Image, Modal, NumberInput, SimpleGrid, Stack, Text } from "@mantine/core";
import { useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { n as formatSystemNumber } from "./systemFormat-CPlfGjD1.js";
import { r as useTranslation, t as AppButton } from "./AppButton-CuYlyF8D.js";
import { a as SectionCard, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { t as AppCombobox } from "./AppCombobox-qXoo6T3H.js";
import { t as SwitchField } from "./SwitchField-Btt-QCN2.js";
import { t as TextField } from "./TextField-C8zZjeCH.js";
import { t as TextareaField } from "./TextareaField-g6S228Ke.js";
import { t as useDonationForm } from "./hooks-1Q9RKqSu.js";
import { t as AppActions } from "./AppActions-Dw4oVG-x.js";
// resources/js/features/admin/donation/components/DonationExportPdfModal/components/CertificateFrame.tsx
function CertificateFrame({ children }) {
	return /* @__PURE__ */ jsx(Box, {
		p: 4,
		style: {
			backgroundColor: "#ffffff",
			border: "3px solid #111827",
			height: "100%",
			fontFamily: "'Times New Roman', Times, serif"
		},
		children: /* @__PURE__ */ jsx(Box, {
			style: {
				border: "1px solid #111827",
				backgroundColor: "#ffffff",
				height: "100%",
				fontFamily: "'Times New Roman', Times, serif"
			},
			children
		})
	});
}
// resources/js/features/admin/donation/components/DonationExportPdfModal/components/CertificateBackSide.tsx
function DottedLineField({ label, value }) {
	return /* @__PURE__ */ jsxs(Group, {
		gap: 6,
		wrap: "nowrap",
		align: "flex-end",
		children: [/* @__PURE__ */ jsx(Text, {
			size: "sm",
			fw: 700,
			style: { whiteSpace: "nowrap" },
			children: label
		}), /* @__PURE__ */ jsx(Text, {
			size: "sm",
			fw: 700,
			style: {
				flex: 1,
				borderBottom: "1px dotted #111827",
				paddingLeft: 4
			},
			children: value
		})]
	});
}
function CertificateBackSide({ donationId, dedicationNote, data }) {
	return /* @__PURE__ */ jsx(CertificateFrame, { children: /* @__PURE__ */ jsxs(Stack, {
		justify: "space-between",
		p: "md",
		style: {
			color: "#111827",
			minHeight: 380,
			height: "100%"
		},
		children: [
			/* @__PURE__ */ jsxs(Stack, {
				gap: 2,
				align: "center",
				children: [
					/* @__PURE__ */ jsx(Text, {
						fw: 700,
						size: "xs",
						ta: "center",
						children: "GIÁO HỘI PHẬT GIÁO VIỆT NAM"
					}),
					/* @__PURE__ */ jsx(Text, {
						fw: 800,
						size: "md",
						ta: "center",
						children: data.templeName
					}),
					/* @__PURE__ */ jsx(Text, {
						size: "xs",
						ta: "center",
						children: data.templeAddress
					}),
					/* @__PURE__ */ jsx(Text, {
						fw: 900,
						size: "xl",
						ta: "center",
						mt: 4,
						children: "PHIẾU CÔNG ĐỨC"
					})
				]
			}),
			/* @__PURE__ */ jsxs(Stack, {
				gap: 6,
				px: "xs",
				children: [
					/* @__PURE__ */ jsx(DottedLineField, {
						label: "Ghi nhận công đức của Phật tử:",
						value: data.donorDisplay
					}),
					/* @__PURE__ */ jsx(DottedLineField, {
						label: "Địa chỉ / Liên hệ:",
						value: data.contactDisplay || "\xA0"
					}),
					/* @__PURE__ */ jsx(DottedLineField, {
						label: "Đã phát tâm công đức vào việc:",
						value: data.purposeDisplay
					}),
					data.isMonetary ? /* @__PURE__ */ jsxs(Group, {
						gap: 6,
						wrap: "nowrap",
						align: "flex-end",
						children: [
							/* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 700,
								style: { whiteSpace: "nowrap" },
								children: "Số tiền là:"
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 700,
								style: {
									width: "32%",
									borderBottom: "1px dotted #111827",
									paddingLeft: 4
								},
								children: data.amountDisplay
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 700,
								style: {
									whiteSpace: "nowrap",
									marginLeft: 8
								},
								children: "Bằng chữ:"
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "sm",
								fw: 600,
								style: {
									flex: 1,
									borderBottom: "1px dotted #111827",
									paddingLeft: 4
								},
								children: data.amountInWords
							})
						]
					}) : /* @__PURE__ */ jsx(DottedLineField, {
						label: "Hiện vật / Hình thức:",
						value: data.amountDisplay
					}),
					dedicationNote && /* @__PURE__ */ jsx(DottedLineField, {
						label: "Lời hồi hướng:",
						value: dedicationNote
					}),
					/* @__PURE__ */ jsxs(Stack, {
						gap: 2,
						align: "center",
						mt: "xs",
						children: [
							/* @__PURE__ */ jsx(Text, {
								size: "sm",
								ta: "center",
								children: "Nguyện cầu Phật Tổ chứng minh, độ trì tín chủ Gia Đình"
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "lg",
								fw: 700,
								fs: "italic",
								ta: "center",
								children: "An Khang Thịnh Vượng!"
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "xs",
								fw: 700,
								ta: "center",
								children: "NAM MÔ CÔNG ĐỨC LÂM BỒ TÁT MA HA TÁT TÁC ĐẠI CHỨNG MINH"
							})
						]
					})
				]
			}),
			/* @__PURE__ */ jsxs(Box, {
				pt: 4,
				style: {
					display: "grid",
					gridTemplateColumns: "1fr auto 1fr",
					alignItems: "end",
					gap: 8
				},
				children: [
					/* @__PURE__ */ jsxs(Text, {
						fz: 11,
						lh: 1.35,
						children: [
							"Đã ghi vào Sổ Vàng Công Đức số ",
							/* @__PURE__ */ jsxs(Text, {
								span: true,
								fw: 700,
								children: ["#", donationId]
							}),
							"/",
							data.year
						]
					}),
					/* @__PURE__ */ jsx(Box, {
						px: "sm",
						py: 3,
						style: {
							border: "1.5px solid #111827",
							whiteSpace: "nowrap"
						},
						children: /* @__PURE__ */ jsx(Text, {
							size: "sm",
							fw: 700,
							fs: "italic",
							children: "Phúc Tuệ Song Tu"
						})
					}),
					/* @__PURE__ */ jsxs(Stack, {
						align: "center",
						gap: 2,
						style: { justifySelf: "end" },
						children: [
							/* @__PURE__ */ jsxs(Text, {
								fz: 11,
								fs: "italic",
								ta: "center",
								children: [
									data.templeTitleName,
									", ngày ",
									data.day,
									" tháng ",
									data.month,
									" năm ",
									data.year
								]
							}),
							/* @__PURE__ */ jsx(Text, {
								size: "xs",
								fw: 700,
								ta: "center",
								children: "TRỤ TRÌ"
							}),
							/* @__PURE__ */ jsx(Box, { mih: 64 }),
							data.abbotName && /* @__PURE__ */ jsx(Text, {
								size: "xs",
								fw: 700,
								fs: "italic",
								ta: "center",
								children: data.abbotName
							})
						]
					})
				]
			})
		]
	}) });
}
// resources/js/features/admin/donation/components/DonationExportPdfModal/components/CertificateFrontSide.tsx
function CertificateFrontSide({ templeName, templeAddress, pdfAssets }) {
	return /* @__PURE__ */ jsx(CertificateFrame, { children: /* @__PURE__ */ jsxs(SimpleGrid, {
		cols: {
			base: 1,
			sm: 2
		},
		spacing: 0,
		style: {
			height: "100%",
			minHeight: 380
		},
		children: [/* @__PURE__ */ jsxs(Stack, {
			align: "center",
			justify: "space-between",
			p: "md",
			gap: "sm",
			style: {
				borderRight: "1px solid #111827",
				height: "100%"
			},
			children: [
				/* @__PURE__ */ jsx(Box, { h: 20 }),
				pdfAssets?.quanAmImageUrl && /* @__PURE__ */ jsx(Image, {
					src: pdfAssets.quanAmImageUrl,
					alt: "Quan Thế Âm Bồ Tát",
					maw: 500,
					mah: 700,
					fit: "contain"
				}),
				/* @__PURE__ */ jsx(Text, {
					fw: 700,
					size: "sm",
					c: "#111827",
					ta: "center",
					children: "NAM MÔ QUAN THẾ ÂM BỒ TÁT"
				})
			]
		}), /* @__PURE__ */ jsxs(Stack, {
			align: "center",
			justify: "space-between",
			p: "md",
			gap: "sm",
			style: { height: "100%" },
			children: [
				/* @__PURE__ */ jsx(Text, {
					fw: 700,
					size: "sm",
					c: "#111827",
					ta: "center",
					children: "GIÁO HỘI PHẬT GIÁO VIỆT NAM"
				}),
				/* @__PURE__ */ jsxs(Stack, {
					align: "center",
					gap: "md",
					children: [/* @__PURE__ */ jsx(Text, {
						fw: 800,
						size: "xl",
						c: "#111827",
						ta: "center",
						lh: 1.3,
						children: templeName
					}), pdfAssets?.templeLogoUrl && /* @__PURE__ */ jsx(Image, {
						src: pdfAssets.templeLogoUrl,
						alt: templeName,
						maw: 115,
						mah: 115,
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
// resources/js/features/admin/donation/components/DonationExportPdfModal/utils/certificateFormatters.ts
function toVietnameseWords(amount) {
	const rounded = Math.round(amount);
	if (rounded <= 0) return "Không đồng";
	const digits = [
		"không",
		"một",
		"hai",
		"ba",
		"bốn",
		"năm",
		"sáu",
		"bảy",
		"tám",
		"chín"
	];
	const units = [
		"",
		"nghìn",
		"triệu",
		"tỷ",
		"nghìn tỷ",
		"triệu tỷ"
	];
	const readTriple = (num, readZeroHundred) => {
		const hundred = Math.floor(num / 100);
		const ten = Math.floor(num % 100 / 10);
		const unit = num % 10;
		const parts = [];
		if (hundred > 0 || readZeroHundred) parts.push(`${digits[hundred]} trăm`);
		if (ten > 1) {
			parts.push(`${digits[ten]} mươi`);
			if (unit === 1) parts.push("mốt");
			else if (unit === 5) parts.push("lăm");
			else if (unit > 0) parts.push(digits[unit] ?? "");
		} else if (ten === 1) {
			parts.push("mười");
			if (unit === 5) parts.push("lăm");
			else if (unit > 0) parts.push(digits[unit] ?? "");
		} else if (unit > 0) {
			if (hundred > 0 || readZeroHundred) parts.push("lẻ");
			parts.push(digits[unit] ?? "");
		}
		return parts.join(" ");
	};
	const groups = [];
	let temp = rounded;
	while (temp > 0) {
		groups.push(temp % 1e3);
		temp = Math.floor(temp / 1e3);
	}
	const words = [];
	for (let i = groups.length - 1; i >= 0; i--) {
		const groupVal = groups[i] ?? 0;
		if (groupVal === 0) continue;
		const text = readTriple(groupVal, i < groups.length - 1);
		words.push(units[i] ? `${text} ${units[i]}` : text);
	}
	const result = `${words.join(" ").trim()} đồng`;
	return result.charAt(0).toUpperCase() + result.slice(1);
}
function parseDateParts(rawDate) {
	if (rawDate) {
		const ddmmyyyy = rawDate.match(/^(\d{2})-(\d{2})-(\d{4})/);
		if (ddmmyyyy) return {
			day: ddmmyyyy[1] ?? "",
			month: ddmmyyyy[2] ?? "",
			year: ddmmyyyy[3] ?? ""
		};
		const parsed = new Date(rawDate);
		if (!Number.isNaN(parsed.getTime())) return {
			day: String(parsed.getDate()).padStart(2, "0"),
			month: String(parsed.getMonth() + 1).padStart(2, "0"),
			year: String(parsed.getFullYear())
		};
	}
	const now = /* @__PURE__ */ new Date();
	return {
		day: String(now.getDate()).padStart(2, "0"),
		month: String(now.getMonth() + 1).padStart(2, "0"),
		year: String(now.getFullYear())
	};
}
function buildCertificateDisplayData(item, templeInfo, locale, inKindLabel) {
	const templeTitleName = templeInfo?.name?.trim() || "Chùa Long Khánh";
	const templeName = templeTitleName.toUpperCase();
	const templeAddress = templeInfo?.address?.trim() || "Địa chỉ nơi thờ tự đang được cập nhật";
	const abbotName = templeInfo?.contact_person || "";
	const donorDisplay = item.is_anonymous ? "Phật tử ẩn danh" : `${item.donor_name}${item.buddhist_phap_danh ? ` (Pháp danh: ${item.buddhist_phap_danh})` : ""}`;
	const contactDisplay = [item.donor_phone, item.donor_email].filter(Boolean).join(" - ");
	const purposeParts = [
		item.fund_name,
		item.event_title ? `Sự kiện: ${item.event_title}` : null,
		item.charity_activity_title ? `Hoạt động: ${item.charity_activity_title}` : null
	].filter(Boolean);
	const purposeDisplay = purposeParts.length > 0 ? purposeParts.join(" — ") : "Xây dựng tôn tạo nhà chùa";
	const isMonetary = item.amount > 0;
	const amountDisplay = isMonetary ? `${formatSystemNumber(item.amount, void 0, void 0, locale)} ${item.currency || "VND"}` : item.payment_reference || inKindLabel;
	const amountInWords = isMonetary ? toVietnameseWords(item.amount) : "";
	const { day, month, year } = parseDateParts(item.confirmed_at || item.created_at);
	return {
		templeName,
		templeTitleName,
		templeAddress,
		abbotName,
		donorDisplay,
		contactDisplay,
		purposeDisplay,
		isMonetary,
		amountDisplay,
		amountInWords,
		day,
		month,
		year
	};
}
// resources/js/features/admin/donation/components/DonationExportPdfModal/DonationExportPdfModal.tsx
function DonationExportPdfModal({ opened, onClose, item, templeInfo, pdfAssets, exportPdfUrl, locale }) {
	const { t } = useTranslation();
	const displayData = buildCertificateDisplayData(item, templeInfo, locale, t("donation.inKindBadge"));
	function handleConfirmExport() {
		window.open(exportPdfUrl, "_blank", "noopener,noreferrer");
		onClose();
	}
	return /* @__PURE__ */ jsx(Modal, {
		opened,
		onClose,
		title: t("donation.exportPdfPreviewTitle"),
		size: "min(1200px, 95vw)",
		centered: true,
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [/* @__PURE__ */ jsxs(SimpleGrid, {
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
						children: "Mặt trước (Bìa ngoài)"
					}), /* @__PURE__ */ jsx(CertificateFrontSide, {
						templeName: displayData.templeName,
						templeAddress: displayData.templeAddress,
						pdfAssets
					})]
				}), /* @__PURE__ */ jsxs(Stack, {
					gap: "xs",
					children: [/* @__PURE__ */ jsx(Text, {
						size: "xs",
						fw: 600,
						c: "dimmed",
						tt: "uppercase",
						children: "Mặt sau (Phiếu công đức)"
					}), /* @__PURE__ */ jsx(CertificateBackSide, {
						donationId: item.id,
						dedicationNote: item.dedication_note,
						data: displayData
					})]
				})]
			}), /* @__PURE__ */ jsxs(Group, {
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
					children: t("donation.confirmExportPdf")
				})]
			})]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/components/DonationAssociationSection.tsx
function DonationAssociationSection({ data, errors, events, charityActivities, statuses, onChange }) {
	const { t } = useTranslation();
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("donation.formAssociationTitle"),
		description: t("donation.formAssociationDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.relatedEvent"),
						placeholder: t("donation.relatedEventPlaceholder"),
						data: events,
						value: data.related_event_id || null,
						error: errors.related_event_id,
						onChange: (value) => onChange("related_event_id", value ?? ""),
						clearable: true,
						searchable: true
					}), /* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.charityActivity"),
						placeholder: t("donation.charityActivityPlaceholder"),
						data: charityActivities,
						value: data.charity_activity_id || null,
						error: errors.charity_activity_id,
						onChange: (value) => onChange("charity_activity_id", value ?? ""),
						clearable: true,
						searchable: true
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.status"),
						data: statuses,
						value: data.status || null,
						error: errors.status,
						onChange: (value) => onChange("status", value ?? "pending"),
						searchable: true
					}), /* @__PURE__ */ jsx(TextField, {
						label: t("donation.receiptUrl"),
						placeholder: t("donation.receiptUrlPlaceholder"),
						value: data.receipt_url,
						error: errors.receipt_url,
						onChange: (e) => onChange("receipt_url", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsx(SwitchField, {
					label: t("donation.receiptIssued"),
					description: t("donation.receiptIssuedHint"),
					checked: data.receipt_issued,
					onChange: (e) => onChange("receipt_issued", e.currentTarget.checked)
				})
			]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/components/DonationDonorSection.tsx
function DonationDonorSection({ data, errors, buddhists, onChange }) {
	const { t } = useTranslation();
	const handleBuddhistChange = (value) => {
		const nextId = value ?? "";
		onChange("buddhist_id", nextId);
		if (!nextId) return;
		const matched = buddhists.find((b) => b.value === nextId);
		if (matched) {
			onChange("donor_name", matched.name);
			if (matched.phone) onChange("donor_phone", matched.phone);
			if (matched.email) onChange("donor_email", matched.email);
		}
	};
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("donation.formDonorTitle"),
		description: t("donation.formDonorDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.buddhist"),
						placeholder: t("donation.buddhistPlaceholder"),
						data: buddhists,
						value: data.buddhist_id || null,
						error: errors.buddhist_id,
						onChange: handleBuddhistChange,
						clearable: true,
						searchable: true
					}), /* @__PURE__ */ jsx(TextField, {
						label: t("donation.donorName"),
						placeholder: t("donation.donorNamePlaceholder"),
						required: true,
						value: data.donor_name,
						error: errors.donor_name,
						onChange: (e) => onChange("donor_name", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(TextField, {
						label: t("donation.donorPhone"),
						placeholder: t("donation.donorPhonePlaceholder"),
						value: data.donor_phone,
						error: errors.donor_phone,
						onChange: (e) => onChange("donor_phone", e.currentTarget.value)
					}), /* @__PURE__ */ jsx(TextField, {
						label: t("donation.donorEmail"),
						placeholder: t("donation.donorEmailPlaceholder"),
						value: data.donor_email,
						error: errors.donor_email,
						onChange: (e) => onChange("donor_email", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsx(SwitchField, {
					label: t("donation.isAnonymous"),
					description: t("donation.isAnonymousHint"),
					checked: data.is_anonymous,
					onChange: (e) => onChange("is_anonymous", e.currentTarget.checked)
				})
			]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/components/DonationTransactionSection.tsx
function DonationTransactionSection({ data, errors, funds, paymentMethods, onChange }) {
	const { t } = useTranslation();
	const isNonMonetary = data.payment_method === "in_kind" || data.payment_method === "other";
	return /* @__PURE__ */ jsx(SectionCard, {
		title: t("donation.formTransactionTitle"),
		description: t("donation.formTransactionDescription"),
		children: /* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.fund"),
						placeholder: t("donation.fundPlaceholder"),
						required: true,
						data: funds.map((fund) => ({
							value: String(fund.id),
							label: fund.fund_name,
							disabled: !fund.is_active
						})),
						value: data.fund_id || null,
						error: errors.fund_id,
						onChange: (value) => onChange("fund_id", value ?? ""),
						searchable: true,
						clearable: true
					}), /* @__PURE__ */ jsx(AppCombobox, {
						label: t("donation.paymentMethod"),
						data: paymentMethods,
						value: data.payment_method || null,
						error: errors.payment_method,
						onChange: (value) => onChange("payment_method", value ?? "cash"),
						searchable: true
					})]
				}),
				/* @__PURE__ */ jsxs(SimpleGrid, {
					cols: {
						base: 1,
						sm: 2
					},
					spacing: "md",
					style: { alignItems: "flex-start" },
					children: [/* @__PURE__ */ jsx(NumberInput, {
						label: isNonMonetary ? t("donation.estimatedValue") : t("donation.amount"),
						placeholder: isNonMonetary ? t("donation.estimatedValuePlaceholder") : t("donation.amountPlaceholder"),
						required: !isNonMonetary,
						min: isNonMonetary ? 0 : 1e3,
						step: 1e4,
						thousandSeparator: ",",
						value: data.amount === "" ? "" : Number(data.amount),
						error: errors.amount,
						onChange: (val) => onChange("amount", val === "" || val === null ? "" : String(val))
					}), /* @__PURE__ */ jsx(TextField, {
						label: isNonMonetary ? t("donation.inKindItem") : t("donation.paymentReference"),
						placeholder: isNonMonetary ? t("donation.inKindItemPlaceholder") : t("donation.paymentReferencePlaceholder"),
						required: isNonMonetary && Number(data.amount || 0) <= 0,
						value: data.payment_reference,
						error: errors.payment_reference,
						onChange: (e) => onChange("payment_reference", e.currentTarget.value)
					})]
				}),
				/* @__PURE__ */ jsx(TextareaField, {
					label: t("donation.dedicationNote"),
					placeholder: t("donation.dedicationNotePlaceholder"),
					rows: 3,
					value: data.dedication_note,
					error: errors.dedication_note,
					onChange: (e) => onChange("dedication_note", e.currentTarget.value)
				})
			]
		})
	});
}
// resources/js/features/admin/donation/components/DonationForm/DonationForm.tsx
function DonationForm({ item, templeInfo, pdfAssets, funds, buddhists, events, charityActivities, statuses, paymentMethods, indexUrl, actionUrl, deleteUrl, exportPdfUrl }) {
	const { locale } = usePage().props;
	const { t } = useTranslation();
	const [exportModalOpen, setExportModalOpen] = useState(false);
	const activeFund = funds.find((fund) => fund.is_active);
	const defaultFundId = activeFund ? String(activeFund.id) : "";
	const { form, submitForm } = useDonationForm(item, defaultFundId);
	function handleSubmit(event) {
		event.preventDefault();
		submitForm(actionUrl);
	}
	return /* @__PURE__ */ jsxs("form", {
		onSubmit: handleSubmit,
		noValidate: true,
		children: [/* @__PURE__ */ jsxs(Stack, {
			gap: "md",
			children: [
				/* @__PURE__ */ jsx(DonationDonorSection, {
					data: form.data,
					errors: form.errors,
					buddhists,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(DonationTransactionSection, {
					data: form.data,
					errors: form.errors,
					funds,
					paymentMethods,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(DonationAssociationSection, {
					data: form.data,
					errors: form.errors,
					events,
					charityActivities,
					statuses,
					onChange: form.setData
				}),
				/* @__PURE__ */ jsx(AppActions, {
					back: {
						href: indexUrl,
						label: t("actions.backToList")
					},
					save: {
						loading: form.processing,
						label: t("actions.save")
					},
					delete: item && deleteUrl ? {
						show: true,
						href: deleteUrl,
						label: t("actions.delete")
					} : false,
					exportPdf: item && exportPdfUrl ? {
						show: true,
						onClick: () => setExportModalOpen(true),
						label: t("donation.exportPdf")
					} : false,
					scrollTopLabel: t("actions.scrollToTop")
				})
			]
		}), item && exportPdfUrl && /* @__PURE__ */ jsx(DonationExportPdfModal, {
			opened: exportModalOpen,
			onClose: () => setExportModalOpen(false),
			item,
			templeInfo,
			pdfAssets,
			exportPdfUrl,
			locale
		})]
	});
}
export { DonationForm as t };

//# sourceMappingURL=DonationForm-O-TatLHR.js.map