import { router, useForm } from "@inertiajs/react";
import { useCallback, useEffect, useRef, useState } from "react";
import { Group } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { r as useSystemFormat } from "./systemFormat-CPlfGjD1.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { i as AppText, s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/donation/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	id: "id",
	donor_name: "donorName",
	amount: "amount",
	payment_method: "paymentMethod",
	status: "status",
	confirmed_at: "confirmedAt",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	id: "id",
	donorName: "donor_name",
	donor_name: "donor_name",
	amount: "amount",
	paymentMethod: "payment_method",
	payment_method: "payment_method",
	status: "status",
	confirmedAt: "confirmed_at",
	confirmed_at: "confirmed_at",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
function isColumnAccessor(value) {
	return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
// resources/js/features/admin/donation/hooks/useDonation.ts
function useDonation({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.perPage
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.perPage));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.perPage) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.perPage
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.perPage));
	}
	const visitIndex = useCallback((overrides = {}, replace = false) => {
		const nextFundId = overrides.fundId !== void 0 ? overrides.fundId : filters.fundId;
		const nextStatus = overrides.status !== void 0 ? overrides.status : filters.status;
		const nextPaymentMethod = overrides.paymentMethod !== void 0 ? overrides.paymentMethod : filters.paymentMethod;
		router.get(indexUrl, {
			search: overrides.search ?? search,
			...nextFundId ? { fundId: nextFundId } : {},
			...nextStatus ? { status: nextStatus } : {},
			...nextPaymentMethod ? { paymentMethod: nextPaymentMethod } : {},
			sortBy: overrides.sortBy ?? filters.sortBy,
			sortDir: overrides.sortDir ?? filters.sortDir,
			perPage: overrides.perPage ?? Number(perPage),
			page: overrides.page ?? currentPage
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}, [
		indexUrl,
		search,
		filters.fundId,
		filters.status,
		filters.paymentMethod,
		filters.sortBy,
		filters.sortDir,
		perPage,
		currentPage
	]);
	const searchDonations = useCallback(() => {
		visitIndex({
			search: search.trim(),
			page: 1
		}, true);
	}, [visitIndex, search]);
	const resetFilters = useCallback(() => {
		setSearch("");
		setPerPage(String(10));
		visitIndex({
			search: "",
			fundId: null,
			status: null,
			paymentMethod: null,
			sortBy: DEFAULT_SORT_BY,
			sortDir: DEFAULT_SORT_DIR,
			perPage: 10,
			page: 1
		}, true);
	}, [visitIndex]);
	const changeSort = useCallback((accessor, sortDir) => {
		if (!isColumnAccessor(accessor)) return;
		visitIndex({
			sortBy: SORT_ACCESSOR_TO_QUERY[accessor],
			sortDir,
			page: 1
		});
	}, [visitIndex]);
	const changeRecordsPerPage = useCallback((nextPerPage) => {
		setPerPage(String(nextPerPage));
		visitIndex({
			perPage: nextPerPage,
			page: 1
		});
	}, [visitIndex]);
	const changeFundFilter = useCallback((value) => {
		visitIndex({
			fundId: value ? Number(value) : null,
			page: 1
		});
	}, [visitIndex]);
	const changeStatusFilter = useCallback((value) => {
		visitIndex({
			status: value || null,
			page: 1
		});
	}, [visitIndex]);
	const changePaymentMethodFilter = useCallback((value) => {
		visitIndex({
			paymentMethod: value || null,
			page: 1
		});
	}, [visitIndex]);
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean(search.trim() || filters.search?.trim()) || Boolean(filters.fundId) || Boolean(filters.status) || Boolean(filters.paymentMethod) || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || filters.perPage !== 10,
		searchDonations,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		changeFundFilter,
		changeStatusFilter,
		changePaymentMethodFilter,
		visitIndex
	};
}
// resources/js/features/admin/donation/hooks/useDonationAdditionalColumns.tsx
function useDonationAdditionalColumns(_locale) {
	const { t } = useTranslation();
	const { numberFormat } = useSystemFormat();
	return [
		{
			accessor: "fund_name",
			title: t("donation.fund"),
			noWrap: true,
			toggleable: true,
			render: (record) => record.fund_name ?? "—"
		},
		{
			accessor: "buddhist_name",
			title: t("donation.buddhist"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => {
				if (!record.buddhist_name) return "—";
				return record.buddhist_phap_danh ? `${record.buddhist_name} (${record.buddhist_phap_danh})` : record.buddhist_name;
			}
		},
		{
			accessor: "donor_phone",
			title: t("donation.donorPhone"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.donor_phone || "—"
		},
		{
			accessor: "donor_email",
			title: t("donation.donorEmail"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.donor_email || "—"
		},
		{
			accessor: "is_anonymous",
			title: t("donation.isAnonymous"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => /* @__PURE__ */ jsx(StatusBadge, {
				status: record.is_anonymous ? "published" : "inactive",
				labels: {
					published: t("actions.yes"),
					inactive: t("actions.no")
				}
			})
		},
		{
			accessor: "amount",
			title: t("donation.amount"),
			sortable: true,
			noWrap: true,
			toggleable: true,
			render: (record) => /* @__PURE__ */ jsx(AppText, {
				size: "sm",
				fw: 600,
				children: record.amount > 0 ? `${numberFormat.format(record.amount)} ${record.currency}` : record.payment_reference || t("donation.inKindBadge")
			})
		},
		{
			accessor: "currency",
			title: t("donation.currency"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.currency || "—"
		},
		{
			accessor: "payment_method",
			title: t("donation.paymentMethod"),
			sortable: true,
			noWrap: true,
			toggleable: true,
			render: (record) => {
				const key = `donation.paymentMethodOptions.${record.payment_method}`;
				const translated = t(key);
				return translated !== key ? translated : record.payment_method_label || record.payment_method;
			}
		},
		{
			accessor: "payment_reference",
			title: t("donation.paymentReference"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.payment_reference || "—"
		},
		{
			accessor: "dedication_note",
			title: t("donation.dedicationNote"),
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.dedication_note || "—"
		},
		{
			accessor: "event_title",
			title: t("donation.relatedEvent"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.event_title || "—"
		},
		{
			accessor: "charity_activity_title",
			title: t("donation.charityActivity"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.charity_activity_title || "—"
		},
		{
			accessor: "status",
			title: t("donation.status"),
			sortable: true,
			noWrap: true,
			toggleable: true,
			render: (record) => /* @__PURE__ */ jsx(StatusBadge, {
				status: record.status,
				labels: {
					pending: t("donation.statusOptions.pending"),
					confirmed: t("donation.statusOptions.confirmed"),
					failed: t("donation.statusOptions.failed"),
					refunded: t("donation.statusOptions.refunded"),
					cancelled: t("donation.statusOptions.cancelled")
				}
			})
		},
		{
			accessor: "confirmed_at",
			title: t("donation.confirmedAt"),
			sortable: true,
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.confirmed_at ?? "—"
		},
		{
			accessor: "receipt_issued",
			title: t("donation.receiptIssued"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => /* @__PURE__ */ jsx(StatusBadge, {
				status: record.receipt_issued ? "confirmed" : "inactive",
				labels: {
					confirmed: t("actions.yes"),
					inactive: t("actions.no")
				}
			})
		},
		{
			accessor: "receipt_url",
			title: t("donation.receiptUrl"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.receipt_url || "—"
		},
		{
			accessor: "created_at",
			title: t("donation.createdAt"),
			sortable: true,
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.created_at_formatted ?? record.created_at ?? "—"
		},
		{
			accessor: "created_name",
			title: t("donation.createdBy"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("donation.updatedAt"),
			sortable: true,
			noWrap: true,
			toggleable: true,
			render: (record) => record.updated_at_formatted ?? record.updated_at ?? "—"
		},
		{
			accessor: "updated_name",
			title: t("donation.updatedBy"),
			noWrap: true,
			toggleable: true,
			defaultToggle: false,
			render: (record) => record.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("donation.actions"),
			textAlign: "right",
			toggleable: false,
			render: (record) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [record.detail_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.edit"),
						onClick: () => router.visit(record.detail_url),
						"aria-label": `${t("actions.edit")}: ${record.donor_name}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
						})
					})
				}), record.delete_confirmation_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						title: t("actions.delete"),
						onClick: () => router.visit(record.delete_confirmation_url),
						"aria-label": `${t("actions.delete")}: ${record.donor_name}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "trash",
							size: 17
						})
					})
				})]
			})
		}
	];
}
// resources/js/features/admin/donation/hooks/useDonationColumns.ts
function useDonationColumns(rowOffset = 0) {
	const { t } = useTranslation();
	return [{
		accessor: "index",
		title: t("donation.index"),
		textAlign: "center",
		width: 72,
		noWrap: true,
		toggleable: false,
		render: (_record, index) => rowOffset + index + 1
	}, {
		accessor: "donor_name",
		title: t("donation.donorName"),
		sortable: true,
		noWrap: true,
		toggleable: false,
		render: (record) => record.is_anonymous ? `${record.donor_name} (${t("donation.anonymousLabel")})` : record.donor_name
	}];
}
// resources/js/features/admin/donation/utils/donationFormData.ts
function getDonationFormData(item, defaultFundId = "") {
	return {
		fund_id: item?.fund_id ? String(item.fund_id) : defaultFundId,
		buddhist_id: item?.buddhist_id ? String(item.buddhist_id) : "",
		donor_name: item?.donor_name ?? "",
		donor_phone: item?.donor_phone ?? "",
		donor_email: item?.donor_email ?? "",
		is_anonymous: Boolean(item?.is_anonymous ?? false),
		amount: item?.amount !== void 0 && item?.amount !== null ? String(item.amount) : "",
		currency: item?.currency ?? "VND",
		payment_method: item?.payment_method ?? "cash",
		payment_reference: item?.payment_reference ?? "",
		dedication_note: item?.dedication_note ?? "",
		related_event_id: item?.related_event_id ? String(item.related_event_id) : "",
		charity_activity_id: item?.charity_activity_id ? String(item.charity_activity_id) : "",
		status: item?.status ?? "pending",
		receipt_issued: Boolean(item?.receipt_issued ?? false),
		receipt_url: item?.receipt_url ?? "",
		...item ? { version: item.version } : {}
	};
}
function serializeDonationFormData(data) {
	const isNonMonetary = data.payment_method === "in_kind" || data.payment_method === "other";
	return {
		fund_id: data.fund_id ? Number(data.fund_id) : null,
		buddhist_id: data.buddhist_id ? Number(data.buddhist_id) : null,
		donor_name: data.donor_name.trim(),
		donor_phone: data.donor_phone.trim() || null,
		donor_email: data.donor_email.trim() || null,
		is_anonymous: Boolean(data.is_anonymous),
		amount: data.amount === "" ? isNonMonetary ? 0 : null : Number(data.amount),
		currency: data.currency || "VND",
		payment_method: data.payment_method || "cash",
		payment_reference: data.payment_reference.trim() || null,
		dedication_note: data.dedication_note.trim() || null,
		related_event_id: data.related_event_id ? Number(data.related_event_id) : null,
		charity_activity_id: data.charity_activity_id ? Number(data.charity_activity_id) : null,
		status: data.status || "pending",
		receipt_issued: Boolean(data.receipt_issued),
		receipt_url: data.receipt_url.trim() || null,
		...data.version !== void 0 ? { version: data.version } : {}
	};
}
// resources/js/features/admin/donation/hooks/useDonationForm.ts
function useDonationForm(item, defaultFundId = "") {
	const isUpdate = Boolean(item);
	const form = useForm(getDonationFormData(item, defaultFundId));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		if (!itemRef.current) return;
		const latestData = getDonationFormData(itemRef.current, defaultFundId);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item,
		defaultFundId,
		setData,
		setDefaults
	]);
	form.transform((data) => serializeDonationFormData(data));
	const submitForm = (actionUrl) => {
		if (isUpdate) {
			form.put(actionUrl, { preserveScroll: true });
			return;
		}
		form.post(actionUrl, { preserveScroll: true });
	};
	return {
		form,
		submitForm,
		isUpdate
	};
}
export { PER_PAGE_OPTIONS as a, useDonation as i, useDonationColumns as n, QUERY_TO_SORT_ACCESSOR as o, useDonationAdditionalColumns as r, useDonationForm as t };

//# sourceMappingURL=hooks-1Q9RKqSu.js.map