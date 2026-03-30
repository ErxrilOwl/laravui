import { InertiaLinkProps } from '@inertiajs/vue3';
import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';
import { format as dateFormat, differenceInHours, differenceInDays, differenceInMinutes } from 'date-fns';
import axios from 'axios';


export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function urlIsActive(urlToCheck: NonNullable<InertiaLinkProps['href']>, currentUrl: string) {
    return toUrl(urlToCheck) === currentUrl;
}

export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}

export function formatMoney(val: number | string) {
    val = typeof val === 'string' ? parseFloat(val) : val;
    return val ? 'PHP ' + val.toFixed(2).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,') : '-';
}

export function formatDate(date: string | number | Date, format = 'yyyy-MM-dd h:mm a') {
    return date ? dateFormat(date, format) : '';
}

export async function initSanctum() {
    await axios.get('/sanctum/csrf-cookie')
        .then(res => {
            console.log(res);
        })
}

export function formatHoursAgo(dateString: string): string {
    const date = new Date(dateString);
    const minutesAgo = differenceInMinutes(new Date(), date);
    const hoursAgo = differenceInHours(new Date(), date);
    const daysAgo = differenceInDays(new Date(), date);

    if (minutesAgo < 1) {
        return 'just now';
    } else if (minutesAgo < 60) {
        return `${minutesAgo} min${minutesAgo > 1 ? 's' : ''} ago`;
    } else if (hoursAgo < 24) {
        return `${hoursAgo} hour${hoursAgo > 1 ? 's' : ''} ago`;
    } else {
        return `${daysAgo} day${daysAgo > 1 ? 's' : ''} ago`;
    }
}
