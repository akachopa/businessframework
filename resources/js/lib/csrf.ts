export function csrfHeaders(): Record<string, string> {
    const meta = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const cookies = document.cookie.split(';');
    let xsrf = '';

    for (const cookie of cookies) {
        const [name, ...rest] = cookie.trim().split('=');

        if (name === 'XSRF-TOKEN') {
            xsrf = decodeURIComponent(rest.join('='));
            break;
        }
    }

    return {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': meta ?? '',
        'X-XSRF-TOKEN': xsrf,
    };
}
