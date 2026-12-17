import { usePage } from "@inertiajs/react";
import { useCallback, useMemo } from "react";
// resources/js/shared/utils/systemFormat.ts
function extractDateParts(date, timeZone) {
	const parts = new Intl.DateTimeFormat("en-GB", {
		timeZone,
		year: "numeric",
		month: "2-digit",
		day: "2-digit",
		hour: "2-digit",
		minute: "2-digit",
		second: "2-digit",
		hour12: false
	}).formatToParts(date);
	const get = (type) => parts.find((p) => p.type === type)?.value ?? "";
	return {
		day: get("day"),
		month: get("month"),
		year: get("year"),
		hour: get("hour") === "24" ? "00" : get("hour"),
		minute: get("minute"),
		second: get("second")
	};
}
function parseFlexibleDate(input, configuredFormat) {
	if (input instanceof Date) return Number.isNaN(input.getTime()) ? null : input;
	const trimmed = input.trim();
	if (!trimmed) return null;
	const ymdMatch = trimmed.match(/^(\d{4})[/-](\d{2})[/-](\d{2})(?:[\sT](\d{2}):(\d{2})(?::(\d{2}))?)?$/);
	if (ymdMatch) {
		const [, yyyy, mm, dd, hh = "00", min = "00", ss = "00"] = ymdMatch;
		const parsed = /* @__PURE__ */ new Date(`${yyyy}-${mm}-${dd}T${hh}:${min}:${ss}`);
		return Number.isNaN(parsed.getTime()) ? null : parsed;
	}
	const dmyOrMdyMatch = trimmed.match(/^(\d{2})[/-](\d{2})[/-](\d{4})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?$/);
	if (dmyOrMdyMatch) {
		const [, first, second, yyyy, hh = "00", min = "00", ss = "00"] = dmyOrMdyMatch;
		const isMdy = configuredFormat === "m/d/Y";
		const parsed = /* @__PURE__ */ new Date(`${yyyy}-${isMdy ? first : second}-${isMdy ? second : first}T${hh}:${min}:${ss}`);
		return Number.isNaN(parsed.getTime()) ? null : parsed;
	}
	const parsed = new Date(trimmed);
	return Number.isNaN(parsed.getTime()) ? null : parsed;
}
var CURRENCY_LOCALE_MAP = {
	VND: "vi-VN",
	USD: "en-US",
	EUR: "de-DE",
	JPY: "ja-JP"
};
function resolveSystemNumberLocale(settings, fallbackLocale) {
	const currency = typeof settings?.currency === "string" && settings.currency.trim() !== "" ? settings.currency.trim().toUpperCase() : "";
	if (currency && CURRENCY_LOCALE_MAP[currency]) return CURRENCY_LOCALE_MAP[currency];
	return fallbackLocale && fallbackLocale.trim() !== "" ? fallbackLocale : "vi-VN";
}
/**
* Format a date string or Date instance according to system general settings.
*/
function formatSystemDate(input, settings) {
	if (!input) return "—";
	const format = typeof settings?.date_format === "string" && settings.date_format.trim() !== "" ? settings.date_format : "d/m/Y";
	const date = parseFlexibleDate(input, format);
	if (!date) return String(input);
	const { day, month, year } = extractDateParts(date, typeof settings?.timezone === "string" && settings.timezone.trim() !== "" ? settings.timezone : "Asia/Ho_Chi_Minh");
	return format.replace("Y", year).replace("m", month).replace("d", day);
}
/**
* Format a date-time string or Date instance according to system date_format and timezone.
*/
function formatSystemDateTime(input, settings) {
	if (!input) return "—";
	const format = typeof settings?.date_format === "string" && settings.date_format.trim() !== "" ? settings.date_format : "d/m/Y";
	const date = parseFlexibleDate(input, format);
	if (!date) return String(input);
	const { day, month, year, hour, minute, second } = extractDateParts(date, typeof settings?.timezone === "string" && settings.timezone.trim() !== "" ? settings.timezone : "Asia/Ho_Chi_Minh");
	return `${format.replace("Y", year).replace("m", month).replace("d", day)} ${hour}:${minute}:${second}`;
}
/**
* Format a numeric value according to the configured system settings.
*/
function formatSystemNumber(value, settings, options, fallbackLocale) {
	if (value === null || value === void 0 || value === "") return "—";
	const numeric = typeof value === "number" ? value : Number(value);
	if (!Number.isFinite(numeric)) return String(value);
	const numberLocale = resolveSystemNumberLocale(settings, fallbackLocale);
	return new Intl.NumberFormat(numberLocale, options).format(numeric);
}
/**
* Format a numeric amount according to the configured system currency.
*/
function formatSystemCurrency(amount, settings, fallbackLocale) {
	if (amount === null || amount === void 0 || amount === "") return "—";
	const numeric = typeof amount === "number" ? amount : Number(amount);
	if (!Number.isFinite(numeric)) return String(amount);
	const currency = typeof settings?.currency === "string" && settings.currency.trim() !== "" ? settings.currency.trim().toUpperCase() : "VND";
	const numberLocale = resolveSystemNumberLocale(settings, fallbackLocale);
	try {
		return new Intl.NumberFormat(numberLocale, {
			style: "currency",
			currency,
			maximumFractionDigits: currency === "VND" || currency === "JPY" ? 0 : 2
		}).format(numeric);
	} catch {
		return `${numeric.toLocaleString(numberLocale)} ${currency}`;
	}
}
/**
* Hook returning system-configured date, datetime, number, and currency formatters.
*/
function useSystemFormat() {
	const pageProps = usePage().props;
	const general = pageProps.systemSettings?.general;
	const locale = pageProps.locale;
	const numberLocale = resolveSystemNumberLocale(general, locale);
	const numberFormat = useMemo(() => new Intl.NumberFormat(numberLocale), [numberLocale]);
	const formatDate = useCallback((value) => formatSystemDate(value, general), [general]);
	const formatDateTime = useCallback((value) => formatSystemDateTime(value, general), [general]);
	const formatNumber = useCallback((value, options) => formatSystemNumber(value, general, options, locale), [general, locale]);
	const formatCurrency = useCallback((amount) => formatSystemCurrency(amount, general, locale), [general, locale]);
	return {
		dateFormat: general?.date_format ?? "d/m/Y",
		timezone: general?.timezone ?? "Asia/Ho_Chi_Minh",
		currency: general?.currency ?? "VND",
		numberLocale,
		numberFormat,
		formatDate,
		formatDateTime,
		formatNumber,
		formatCurrency
	};
}
export { formatSystemNumber as n, useSystemFormat as r, formatSystemDate as t };

//# sourceMappingURL=systemFormat-CPlfGjD1.js.map