<template>
    <MusicLayout>
        <template #title>
            Modifier {{ playlist.title }}
        </template>

        <template #action>
            <Link
                :href="route('playlists.index')"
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
                    <p class="mb-2 text-sm font-medium text-gray-900">Musiques</p>
                    <div class="h-64 overflow-y-auto border border-gray-300 rounded-lg p-3">
                        <div v-for="track in tracks" :key="track.id" class="flex items-center mb-2">
                            <input
                                type="checkbox"
                                :id="'track-' + track.id"
                                :value="track.id"
                                v-model="form.tracks"
                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500"
                            >
                            <label :for="'track-' + track.id" class="ms-2 text-sm text-gray-900">{{ track.title }} - {{ track.artist }}</label>
                        </div>
                    </div>
                    <p v-if="form.errors.tracks" class="mt-2 text-sm text-red-600">{{ form.errors.tracks }}</p>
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
            playlist: Object,
            tracks: Array,
        },
        components: {
            MusicLayout,
            Link,
        },
        data() {
            return {
                form: this.$inertia.form({
                    title: this.playlist.title,
                    tracks: this.playlist.tracks.map(track => track.id),
                }),
            }
        },
        methods: {
            submit() {
                this.form.put(route('playlists.update', { playlist: this.playlist.slug }));
            }
        }
    }
</script>
