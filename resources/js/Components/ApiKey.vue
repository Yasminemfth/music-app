<template>
    <div class="px-6 py-4">
        <!-- Nom de la clé -->
        <div class="font-bold text-xl mb-2">{{ apiKey.name }}</div>

        <!-- La clé n'est plus affichée (elle est hashée), on montre la date à la place -->
        <small class="text-gray-700 text-base">
            Créée le {{ new Date(apiKey.created_at).toLocaleDateString('fr-FR') }}
        </small>

        <p class="mt-5">
            <!-- Bouton Modifier : va sur la route "api-keys.edit" (GET /api-keys/{apiKey}/edit) -->
            <Link
                :href="route('api-keys.edit', { apiKey: apiKey })"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
            >
                Modifier
            </Link>

            <!-- Bouton Supprimer : appelle la route "api-keys.destroy" (DELETE /api-keys/{apiKey}) -->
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