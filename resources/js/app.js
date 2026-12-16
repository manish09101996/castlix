import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('shortlist', {
        count: window.__CASTLIX_SHORTLIST_COUNT__ ?? 0,
        ids: window.__CASTLIX_SHORTLIST_IDS__ ?? [],

        has(id) {
            return this.ids.includes(Number(id));
        },

        async toggle(id, url) {
            const numericId = Number(id);
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({}),
                });

                if (!response.ok) {
                    throw new Error('Failed to update shortlist');
                }

                const data = await response.json();
                this.count = data.count;
                this.ids = (data.ids || []).map(Number);

                window.dispatchEvent(new CustomEvent('castlix-toast', {
                    detail: {
                        message: data.shortlisted
                            ? 'Added to your Casting Shortlist'
                            : 'Removed from your Casting Shortlist',
                        type: data.shortlisted ? 'success' : 'info',
                    },
                }));

                return data;
            } catch (error) {
                console.error(error);
                window.dispatchEvent(new CustomEvent('castlix-toast', {
                    detail: {
                        message: 'Could not update shortlist. Please try again.',
                        type: 'error',
                    },
                }));
            }
        },
    });
});

Alpine.start();
