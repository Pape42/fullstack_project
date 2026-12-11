<template>
    <MusicLayout>
        <template #title>
            Modifier {{ apiKey.name }}
        </template>

        <template #action>
            <Link
                :href="route('dashboard')"
                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5"
            >Retour</Link>
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-md">
                <div class="mb-5">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900">Nom</label>
                    <input
                        type="text"
                        id="name"
                        v-model="form.name"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        required
                    >
                    <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5"
                >Modifier</button>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Edit',
        props: {
            apiKey: Object,
        },
        components: {
            MusicLayout,
            Link,
        },
        data() {
            return {
                form: this.$inertia.form({
                    name: this.apiKey.name,
                }),
            }
        },
        methods: {
            submit() {
                this.form.put(route('api-keys.update', { apiKey: this.apiKey.uuid }));
            }
        }
    }
</script>
