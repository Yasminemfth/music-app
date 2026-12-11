<template>
    <div class="px-6 py-4">
        <div class="font-bold text-xl mb-2">{{ apiKey.name }}</div>
        <small class="text-gray-700 text-base break-all">
            {{ apiKey.key }}
        </small>
        <p class="mt-5">
            <Link
                :href="route('api-keys.edit', { apiKey: apiKey })"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
            >
                Modifier
            </Link>
            <!-- btn Supprimer : on call la route "api-keys.destroy" (DELETE /api-keys/{apiKey}).
                { apiKey: apiKey } = on met l'uuid de cette clé à la place de {apiKey} dans l'URL -->
            <Link
                :href="route('api-keys.destroy', { apiKey: apiKey })"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded ml-2"
                as="button"
                method="delete"
                preserve-scroll
            >
                Supprimer
            </Link>
        </p>
    </div>
</template>

<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'ApiKey',
        components: {
            Link,
        },
        props: {
            apiKey: Object,
        },
    }
</script>