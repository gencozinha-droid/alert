const getCsrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const jsonHeaders = () => ({
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': getCsrfToken(),
});

export const api = {
    get: async (url, params = {}) => {
        const qs = new URLSearchParams(params).toString();
        const fullUrl = qs ? `${url}?${qs}` : url;
        const response = await fetch(fullUrl, {
            method: 'GET',
            headers: { 'Content-Type': 'application/json' },
        });
        return response.json();
    },

    post: async (url, data = {}) => {
        const response = await fetch(url, {
            method: 'POST',
            headers: jsonHeaders(),
            body: JSON.stringify(data),
        });
        return response.json();
    },

    put: async (url, data = {}) => {
        const response = await fetch(url, {
            method: 'PUT',
            headers: jsonHeaders(),
            body: JSON.stringify(data),
        });
        return response.json();
    },

    patch: async (url, data = {}) => {
        const response = await fetch(url, {
            method: 'PATCH',
            headers: jsonHeaders(),
            body: JSON.stringify(data),
        });
        return response.json();
    },

    delete: async (url) => {
        const response = await fetch(url, {
            method: 'DELETE',
            headers: jsonHeaders(),
        });
        return response.json();
    },
};
