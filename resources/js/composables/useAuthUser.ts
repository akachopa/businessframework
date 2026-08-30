import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { User } from '@/types';

export function useAuthUser() {
    return computed((): User => {
        const user = usePage().props.auth.user;

        if (user === null) {
            throw new Error(
                'Halaman ini memerlukan pengguna yang sudah masuk.',
            );
        }

        return user;
    });
}
