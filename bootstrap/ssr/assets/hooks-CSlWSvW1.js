import { router, useForm } from "@inertiajs/react";
import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import { Group } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-BHJaom4X.js";
import { s as Icon } from "./FlashNotifications-X0BYLGMT.js";
import { i as AppTooltip } from "./PageHeader-B4b1xugy.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/donation-fund/constants.ts
var DEFAULT_SORT_BY = "updatedAt";
var DEFAULT_SORT_DIR = "desc";
var PER_PAGE_OPTIONS = [
	10,
	25,
	50,
	100
];
var SORT_ACCESSOR_TO_QUERY = {
	fund_name: "fundName",
	slug: "slug",
	goal_amount: "goalAmount",
	raised_amount: "raisedAmount",
	start_date: "startDate",
	end_date: "endDate",
	is_active: "isActive",
	display_order: "displayOrder",
	created_at: "createdAt",
	updated_at: "updatedAt"
};
var QUERY_TO_SORT_ACCESSOR = {
	fundName: "fund_name",
	fund_name: "fund_name",
	slug: "slug",
	goalAmount: "goal_amount",
	goal_amount: "goal_amount",
	raisedAmount: "raised_amount",
	raised_amount: "raised_amount",
	startDate: "start_date",
	start_date: "start_date",
	endDate: "end_date",
	end_date: "end_date",
	isActive: "is_active",
	is_active: "is_active",
	displayOrder: "display_order",
	display_order: "display_order",
	createdAt: "created_at",
	created_at: "created_at",
	updatedAt: "updated_at",
	updated_at: "updated_at"
};
function isColumnAccessor(value) {
	return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
// resources/js/features/admin/donation-fund/hooks/useDonationFund.ts
function useDonationFund({ filters, indexUrl, currentPage }) {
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
		router.get(indexUrl, {
			search: overrides.search ?? search,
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
		filters.sortBy,
		filters.sortDir,
		perPage,
		currentPage
	]);
	const searchFunds = useCallback(() => {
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
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters: Boolean(filters.search?.trim()) || filters.sortBy !== "updatedAt" || filters.sortDir !== "desc" || filters.perPage !== 10,
		searchFunds,
		resetFilters,
		changeSort,
		changeRecordsPerPage,
		visitIndex
	};
}
// resources/js/features/admin/donation-fund/hooks/useFundAdditionalColumns.tsx
function useFundAdditionalColumns(locale) {
	const { t } = useTranslation();
	const currencyFormat = useMemo(() => new Intl.NumberFormat(locale, {
		style: "currency",
		currency: "VND",
		maximumFractionDigits: 0
	}), [locale]);
	return [
		{
			accessor: "slug",
			title: t("donationFund.slug"),
			sortable: true,
			toggleable: true,
			render: (fund) => fund.slug || "—"
		},
		{
			accessor: "goal_amount",
			title: t("donationFund.goalAmount"),
			sortable: true,
			toggleable: true,
			render: (fund) => fund.goal_amount !== null ? currencyFormat.format(fund.goal_amount) : t("donationFund.unlimited")
		},
		{
			accessor: "raised_amount",
			title: t("donationFund.raisedAmount"),
			sortable: true,
			toggleable: true,
			render: (fund) => currencyFormat.format(fund.raised_amount)
		},
		{
			accessor: "start_date",
			title: t("donationFund.startDate"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (fund) => fund.start_date || "—"
		},
		{
			accessor: "end_date",
			title: t("donationFund.endDate"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (fund) => fund.end_date || t("donationFund.ongoing")
		},
		{
			accessor: "display_order",
			title: t("donationFund.displayOrder"),
			sortable: true,
			toggleable: true,
			render: (fund) => fund.display_order
		},
		{
			accessor: "is_active",
			title: t("donationFund.status"),
			sortable: true,
			toggleable: true,
			render: (fund) => /* @__PURE__ */ jsx(StatusBadge, {
				status: fund.is_active ? "active" : "inactive",
				labels: {
					active: t("donationFund.statusActive"),
					inactive: t("donationFund.statusHidden")
				}
			})
		},
		{
			accessor: "created_at",
			title: t("donationFund.createdAt"),
			sortable: true,
			toggleable: true,
			defaultToggle: false,
			render: (fund) => fund.created_at_formatted || "—"
		},
		{
			accessor: "created_name",
			title: t("donationFund.createdBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (fund) => fund.created_name || "—"
		},
		{
			accessor: "updated_at",
			title: t("donationFund.updatedAt"),
			sortable: true,
			toggleable: true,
			render: (fund) => fund.updated_at_formatted || "—"
		},
		{
			accessor: "updated_name",
			title: t("donationFund.updatedBy"),
			sortable: false,
			toggleable: true,
			defaultToggle: false,
			render: (fund) => fund.updated_name || "—"
		},
		{
			accessor: "actions",
			title: t("donationFund.actions"),
			textAlign: "right",
			toggleable: false,
			render: (fund) => /* @__PURE__ */ jsxs(Group, {
				justify: "flex-end",
				gap: "xs",
				wrap: "nowrap",
				children: [fund.detail_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.edit"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						title: t("actions.edit"),
						onClick: () => router.visit(fund.detail_url),
						"aria-label": `${t("actions.edit")}: ${fund.fund_name}`,
						children: /* @__PURE__ */ jsx(Icon, {
							name: "pencil",
							size: 17
						})
					})
				}), fund.delete_confirmation_url && /* @__PURE__ */ jsx(AppTooltip, {
					label: t("overlay.tooltip.delete"),
					position: "top",
					withArrow: true,
					children: /* @__PURE__ */ jsx(AppActionIcon, {
						variant: "light",
						color: "red",
						title: t("actions.delete"),
						onClick: () => router.visit(fund.delete_confirmation_url),
						"aria-label": `${t("actions.delete")}: ${fund.fund_name}`,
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
// resources/js/features/admin/donation-fund/hooks/useFundColumns.ts
function useFundColumns() {
	const { t } = useTranslation();
	return [{
		accessor: "index",
		title: t("donationFund.index"),
		sortable: false,
		toggleable: false,
		render: (_fund, index) => index + 1
	}, {
		accessor: "fund_name",
		title: t("donationFund.fundName"),
		sortable: true,
		toggleable: false,
		render: (fund) => fund.fund_name
	}];
}
// resources/js/features/admin/donation-fund/utils/fundFormData.ts
function getFundFormData(item) {
	return {
		fund_name: item?.fund_name ?? "",
		slug: item?.slug ?? "",
		description: item?.description ?? "",
		goal_amount: item?.goal_amount !== null && item?.goal_amount !== void 0 ? String(item.goal_amount) : "",
		raised_amount: item?.raised_amount !== void 0 ? String(item.raised_amount) : "0",
		start_date: item?.start_date ?? null,
		end_date: item?.end_date ?? null,
		display_order: item ? String(item.display_order) : "",
		is_active: item?.is_active ?? true
	};
}
function serializeFundFormData(data) {
	const trimmedName = data.fund_name.trim();
	const trimmedSlug = data.slug.trim();
	const trimmedDescription = data.description.trim();
	const parsedGoal = data.goal_amount.trim() !== "" ? Number(data.goal_amount) : null;
	const parsedRaised = data.raised_amount.trim() !== "" ? Number(data.raised_amount) : 0;
	const parsedOrder = data.display_order.trim() !== "" ? Number(data.display_order) : null;
	return {
		fund_name: trimmedName,
		slug: trimmedSlug !== "" ? trimmedSlug : null,
		description: trimmedDescription !== "" ? trimmedDescription : null,
		goal_amount: parsedGoal,
		raised_amount: parsedRaised,
		start_date: data.start_date || null,
		end_date: data.end_date || null,
		display_order: parsedOrder,
		is_active: data.is_active
	};
}
// resources/js/features/admin/donation-fund/hooks/useFundForm.ts
function useFundForm(item) {
	const isUpdate = Boolean(item);
	const form = useForm(getFundFormData(item));
	const { setData, setDefaults } = form;
	const itemRef = useRef(item);
	useEffect(() => {
		itemRef.current = item;
	}, [item]);
	useEffect(() => {
		if (!itemRef.current) return;
		const latestData = getFundFormData(itemRef.current);
		setData(latestData);
		setDefaults(latestData);
	}, [
		item,
		setData,
		setDefaults
	]);
	form.transform((data) => serializeFundFormData(data));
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
export { PER_PAGE_OPTIONS as a, useDonationFund as i, useFundColumns as n, QUERY_TO_SORT_ACCESSOR as o, useFundAdditionalColumns as r, useFundForm as t };

//# sourceMappingURL=hooks-CSlWSvW1.js.map