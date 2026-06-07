import {usePage} from "@inertiajs/vue3";
import {push} from "notivue";

export function truncateString(str, maxLength = 10) {
    if (str.length <= maxLength) {
        return str;
    }
    return str.slice(0, maxLength) + '...';
}

export function getCurrency() {
    return usePage().props.currency;
}

export function numberFormat(number) {
    if (number === null || number === undefined) {
        return '';
    }
    const value = typeof number === 'string' ? parseFloat(number) : number;
    if (isNaN(value)) {
        return '0';
    }
    const decimals = usePage().props.decimal_point || 0;
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    }).format(value);
}

export function formatDatetime(datetime) {
    const date = new Date(datetime);

    const options = {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    };

    return date.toLocaleString('id-ID', options);
}

export function showToast() {
    if (usePage().props.flash.isSuccess) {
        push.success(usePage().props.flash.message)
    } else {
        push.error(usePage().props.flash.message)
    }
}
