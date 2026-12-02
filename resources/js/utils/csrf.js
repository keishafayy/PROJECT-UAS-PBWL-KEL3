export function getCookie(name) {
    const match = document.cookie.match(new RegExp(`(^|;\\s*)(${name})=([^;]*)`));
    return match ? decodeURIComponent(match[3]) : '';
}

export async function csrfFetch(url, options = {}) {
    const method = (options.method || 'GET').toUpperCase();
    const headers = new Headers(options.headers || {});

    if (!headers.has('Accept')) {
        headers.set('Accept', 'application/json');
    }

    if (method !== 'GET' && method !== 'HEAD') {
        const xsrfToken = getCookie('XSRF-TOKEN');
        if (xsrfToken) {
            headers.set('X-XSRF-TOKEN', xsrfToken);
        }
        if (!(options.body instanceof FormData) && !headers.has('Content-Type')) {
            headers.set('Content-Type', 'application/json');
        }
    }

    return fetch(url, {
        ...options,
        method,
        headers,
        credentials: 'same-origin',
    });
}
