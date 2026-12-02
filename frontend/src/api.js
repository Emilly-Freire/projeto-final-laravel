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

    let payload = null;
    if (response.status !== 204) {
        const responseBody = await response.text();
        try {
            payload = responseBody ? JSON.parse(responseBody) : null;
        } catch (error) {
            if (!(error instanceof SyntaxError)) {
                throw error;
            }

            const detail = import.meta.env.DEV
                ? responseBody.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 250)
                : '';
            throw new ApiError(
                `O servidor enviou uma resposta JSON inválida (HTTP ${response.status}).${detail ? ` Detalhe: ${detail}` : ''}`,
                response.status,
            );
        }
    }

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
