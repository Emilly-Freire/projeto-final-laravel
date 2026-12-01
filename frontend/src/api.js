const apiUrl = (import.meta.env.VITE_API_URL || 'http://localhost:8000').replace(/\/$/, '');

export class ApiError extends Error {
    constructor(message, status) {
        super(message);
        this.status = status;
    }
}

export async function apiRequest(path, options = {}) {
    const { headers, ...requestOptions } = options;
    const xsrfToken = document.cookie
        .split('; ')
        .find((cookie) => cookie.startsWith('XSRF-TOKEN='))
        ?.slice('XSRF-TOKEN='.length);
    const response = await fetch(`${apiUrl}${path}`, {
        credentials: 'include',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(xsrfToken ? { 'X-XSRF-TOKEN': decodeURIComponent(xsrfToken) } : {}),
            ...headers,
        },
        ...requestOptions,
    });

    const payload = response.status === 204 ? null : await response.json();

    if (!response.ok) {
        throw new ApiError(
            payload?.message || `A solicitação falhou (${response.status}).`,
            response.status,
        );
    }

    return payload;
}

export async function csrfCookie() {
    const response = await fetch(`${apiUrl}/sanctum/csrf-cookie`, {
        credentials: 'include',
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        throw new ApiError('Não foi possível iniciar a sessão segura.', response.status);
    }
}

export function googleLoginUrl() {
    return `${apiUrl}/auth/google`;
}

export { apiUrl };
