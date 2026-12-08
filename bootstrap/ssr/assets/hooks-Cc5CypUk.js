import { router, useForm } from "@inertiajs/react";
import { useMemo, useState } from "react";
import { Group } from "@mantine/core";
import { r as useTranslation } from "./AppButton-CuYlyF8D.js";
import { t as AppActionIcon } from "./AppActionIcon-CfBIUFjJ.js";
import { t as StatusBadge } from "./StatusBadge-Ch6hUJr1.js";
import { i as Icon } from "./LanguageSwitcher-CBPFjzMr.js";
import { i as AppTooltip } from "./PageHeader-JSF7mLti.js";
import { jsx, jsxs } from "react/jsx-runtime";
// resources/js/features/admin/donation-fund/hooks/useDonationFund.ts
var sortableColumns = /* @__PURE__ */ new Set([
	"fund_name",
	"slug",
	"goal_amount",
	"raised_amount",
	"start_date",
	"end_date",
	"is_active",
	"display_order",
	"created_at",
	"updated_at"
]);
function isSortableColumn(value) {
	return sortableColumns.has(value);
}
function useDonationFund({ filters, indexUrl, currentPage }) {
	const [prevFilters, setPrevFilters] = useState({
		search: filters.search,
		perPage: filters.per_page
	});
	const [search, setSearch] = useState(filters.search ?? "");
	const [perPage, setPerPage] = useState(String(filters.per_page));
	const [fetching, setFetching] = useState(false);
	if (prevFilters.search !== filters.search || prevFilters.perPage !== filters.per_page) {
		setPrevFilters({
			search: filters.search,
			perPage: filters.per_page
		});
		setSearch(filters.search ?? "");
		setPerPage(String(filters.per_page));
	}
	const hasActiveFilters = search.trim() !== "" || filters.per_page !== 10;
	function visitIndex(overrides = {}, replace = false) {
		router.get(indexUrl, {
			search,
			sort_by: filters.sort_by,
			sort_dir: filters.sort_dir,
			per_page: Number(perPage),
			page: currentPage,
			...overrides
		}, {
			preserveState: true,
			preserveScroll: true,
			replace,
			onStart: () => setFetching(true),
			onFinish: () => setFetching(false)
		});
	}
	function searchFunds() {
		visitIndex({
			search: search.trim(),
			page: 1
		}, true);
	}
	function resetFilters() {
		setSearch("");
		setPerPage("10");
		visitIndex({
			search: "",
			sort_by: "display_order",
			sort_dir: "asc",
			per_page: 10,
			page: 1
		}, true);
	}
	function changeSort(sortBy, sortDir) {
		if (!isSortableColumn(sortBy)) return;
		visitIndex({
			sort_by: sortBy,
			sort_dir: sortDir,
			page: 1
		});
	}
	function changeRecordsPerPage(nextPerPage) {
		setPerPage(String(nextPerPage));
		visitIndex({
			per_page: nextPerPage,
			page: 1
		});
	}
	return {
		search,
		setSearch,
		fetching,
		hasActiveFilters,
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
export { useDonationFund as i, useFundColumns as n, useFundAdditionalColumns as r, useFundForm as t };

//# sourceMappingURL=hooks-Cc5CypUk.js.map