<template>
    <MusicLayout>
        <template #title>
            Ajouter une musique
        </template>

        <template #action>
            <Link
                :href="route('tracks.index')"
                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5"
            >Retour</Link>
        </template>

        <template #content>
            <form @submit.prevent="submit" class="max-w-md">
                <div class="mb-5">
                    <label for="title" class="block mb-2 text-sm font-medium text-gray-900">Titre</label>
                    <input
                        type="text"
                        id="title"
                        v-model="form.title"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        required
                    >
                    <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
                </div>

                <div class="mb-5">
                    <label for="artist" class="block mb-2 text-sm font-medium text-gray-900">Artiste</label>
                    <input
                        type="text"
                        id="artist"
                        v-model="form.artist"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        required
                    >
                    <p v-if="form.errors.artist" class="mt-2 text-sm text-red-600">{{ form.errors.artist }}</p>
                </div>

                <div class="mb-5">
                    <label for="image" class="block mb-2 text-sm font-medium text-gray-900">Image</label>
                    <input
                        type="file"
                        id="image"
                        accept="image/*"
                        @input="form.image = $event.target.files[0]"
                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50"
                        required
                    >
                    <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">{{ form.errors.image }}</p>
                </div>

                <div class="mb-5">
                    <label for="music" class="block mb-2 text-sm font-medium text-gray-900">Musique</label>
                    <input
                        type="file"
                        id="music"
                        accept=".mp3,.wav"
                        @input="form.music = $event.target.files[0]"
                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50"
                        required
                    >
                    <p v-if="form.errors.music" class="mt-2 text-sm text-red-600">{{ form.errors.music }}</p>
                </div>

                <div class="flex items-center mb-5">
                    <input
                        type="checkbox"
                        id="display"
                        v-model="form.display"
                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500"
                    >
                    <label for="display" class="ms-2 text-sm font-medium text-gray-900">Afficher</label>
                    <p v-if="form.errors.display" class="ms-2 text-sm text-red-600">{{ form.errors.display }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5"
                >Ajouter</button>
            </form>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Create',
        components: {
            MusicLayout,
            Link,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: '',
                    artist: '',
                    image: null,
                    music: null,
                    display: true,
                }),
            }
        },
        methods: {
            submit() {
                this.form.post(route('tracks.store'));
            }
        }
    }
</script>
