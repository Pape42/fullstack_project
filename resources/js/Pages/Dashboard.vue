<template>
    <MusicLayout>
        <template #title>
            Dashboard
        </template>

        <template #content>
            <h5 class="mb-4 text-xl font-bold text-gray-900">Mes clés API</h5>

            <div v-if="$page.props.newKey" class="p-4 mb-5 text-sm text-green-800 rounded-lg bg-green-50">
                Copiez votre clé maintenant, elle ne sera plus affichée :
                <span class="font-mono font-bold">{{ $page.props.newKey }}</span>
            </div>

            <form @submit.prevent="submit" class="flex items-start gap-2 mb-5 max-w-md">
                <div class="w-full">
                    <input
                        type="text"
                        v-model="form.name"
                        placeholder="Nom de la clé"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        required
                    >
                    <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 whitespace-nowrap"
                >Créer une clé</button>
            </form>

            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">Nom</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="apiKey in apiKeys" :key="apiKey.uuid" class="bg-white border-b border-gray-200">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ apiKey.name }}</td>
                        <td class="px-6 py-4 flex gap-2 justify-end">
                            <Link
                                :href="route('api-keys.edit', { apiKey: apiKey.uuid })"
                                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-3 py-2"
                            >Modifier</Link>
                            <button
                                type="button"
                                @click="deleteKey(apiKey)"
                                class="text-white bg-red-700 hover:bg-red-800 font-medium rounded-lg text-sm px-3 py-2"
                            >Supprimer</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Dashboard',
        props: {
            apiKeys: Array,
        },
        components: {
            MusicLayout,
            Link,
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
            },
            deleteKey(apiKey) {
                this.$inertia.delete(route('api-keys.destroy', { apiKey: apiKey.uuid }));
            }
        }
    }
</script>
