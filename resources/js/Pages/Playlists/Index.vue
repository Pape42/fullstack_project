<template>
    <MusicLayout>
        <template #title>
            Mes playlists
        </template>

        <template #action>
            <Link
                :href="route('playlists.create')"
                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5"
            >Créer une playlist</Link>
        </template>

        <template #content>
            <div class="grid grid-cols-3 gap-4">
                <div
                    v-for="playlist in playlists"
                    :key="playlist.id"
                    class="bg-white border border-gray-200 rounded-lg shadow-sm p-5"
                >
                    <h5 class="mb-2 text-xl font-bold tracking-tight text-gray-900">{{ playlist.title }}</h5>
                    <p class="mb-3 text-sm text-gray-500">{{ playlist.tracks_count }} musique(s)</p>
                    <ul class="mb-3 text-sm text-gray-700">
                        <li v-for="track in playlist.tracks" :key="track.id">
                            {{ track.title }} - {{ track.artist }}
                        </li>
                    </ul>
                    <div class="flex gap-2">
                        <Link
                            :href="route('playlists.edit', { playlist: playlist.slug })"
                            class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-3 py-2"
                        >Modifier</Link>
                        <button
                            type="button"
                            @click="deletePlaylist(playlist)"
                            class="text-white bg-red-700 hover:bg-red-800 font-medium rounded-lg text-sm px-3 py-2"
                        >Supprimer</button>
                    </div>
                </div>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Index',
        props: {
            playlists: Array,
        },
        components: {
            MusicLayout,
            Link,
        },
        methods: {
            deletePlaylist(playlist) {
                this.$inertia.delete(route('playlists.destroy', { playlist: playlist.slug }));
            }
        }
    }
</script>
