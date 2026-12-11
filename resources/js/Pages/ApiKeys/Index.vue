<template>
    <MusicLayout>
        <template #title>
            Clés API
        </template>

        <template #content>
        <!-- on affiche une seule fois, juste après la création -->
        <div v-if="$page.props.plainKey" class="mb-6 p-4 bg-yellow-100 border border-yellow-400 rounded">
            <p class="font-bold mb-2">Copiez votre clé maintenant, vous ne pourrez plus la revoir :</p>
            <code class="break-all">{{ $page.props.plainKey }}</code>
        </div>
            <!-- form de creation -->
            <form @submit.prevent="submit" class="mb-8">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                        Nom de la clé
                    </label>
                    <input
                        id="name"
                        v-model="form.name"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        :class="{ 'border-red-500': form.errors.name }"
                        type="text"
                        placeholder="Ex : App mobile"
                        required
                    >
                    <div class="text-red-500 text-sm">{{ form.errors.name }}</div>
                </div>

                <input
                    type="submit"
                    value="Créer la clé"
                    class="text-white font-bold py-2 px-4 rounded"
                    :class="[form.processing ? 'bg-gray-500' : 'bg-blue-500 hover:bg-blue-700']"
                    :disabled="form.processing"
                >
            </form>

            <!-- liste clés -->
            <p v-if="apiKeys.length === 0" class="text-gray-500">
                Aucune clé pour le moment.
            </p>

            <div class="grid grid-cols-2 gap-4">
                <ApiKey
                    v-for="apiKey in apiKeys"
                    :key="apiKey.uuid"
                    :api-key="apiKey"
                    class="border rounded"
                />
            </div>
        </template>
    </MusicLayout>
</template>

<script>
import MusicLayout from '@/Layouts/MusicLayout.vue';
import ApiKey from '@/Components/ApiKey.vue';

    export default {
        name: 'Index',
        components: {
            MusicLayout,
            ApiKey,
        },
        props: {
            apiKeys: Array,
        },
        data() {
            return {
                form: this.$inertia.form({
                    name: '',
                }),
            }
        },
        methods: {
            submit() {
                this.form.post(route('api-keys.store'), {
                    onSuccess: () => this.form.reset(),
                });
            }
        }
    }
</script>