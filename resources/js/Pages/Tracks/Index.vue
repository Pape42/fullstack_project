<template>
    <MusicLayout>
        <template #title>
            Mes musiques
        </template>

        <template #action>
            <Link
                v-if="$page.props.isAdmin"
                :href="route('tracks.create')"
                class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5"
            >Ajouter une musique</Link>
        </template>

        <template #content>
            <input
                type="text"
                v-model="search"
                placeholder="Rechercher"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 mb-5"
            >

            <div class="grid grid-cols-4 gap-4">
                <Track
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    :track="track"
                    @play="play"
                />
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import Track from '@/Components/Track.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Index',
        props: {
            tracks: Array,
        },
        components: {
            MusicLayout,
            Track,
            Link,
        },
        data() {
            return {
                audio: null,
                search: '',
            }
        },
        computed: {
            filteredTracks() {
                return this.tracks.filter(track =>
                    track.title.toLowerCase().includes(this.search.toLowerCase())
                    || track.artist.toLowerCase().includes(this.search.toLowerCase())
                );
            }
        },
        methods: {
            play(track) {
                if (this.audio) {
                    this.audio.pause();
                }
                this.audio = new Audio('/storage/' + track.music);
                this.audio.play();
            }
        },
        unmounted() {
            if (this.audio) {
                this.audio.pause();
            }
        }
    }
</script>
