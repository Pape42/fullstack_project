<template>
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm cursor-pointer" @click="$emit('play', track)">
        <img class="rounded-t-lg w-full h-48 object-cover" :src="'/storage/' + track.image" :alt="track.title">
        <div class="p-5">
            <h5 class="mb-2 text-xl font-bold tracking-tight text-gray-900">{{ track.title }}</h5>
            <p class="mb-3 font-normal text-gray-700">{{ track.artist }}</p>
            <div v-if="$page.props.isAdmin" class="flex gap-2">
                <div @click.stop>
                    <Link
                        :href="route('tracks.edit', { track: track.uuid })"
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-3 py-2"
                    >Modifier</Link>
                </div>
                <button
                    type="button"
                    @click.stop="deleteTrack"
                    class="text-white bg-red-700 hover:bg-red-800 font-medium rounded-lg text-sm px-3 py-2"
                >Supprimer</button>
            </div>
        </div>
    </div>
</template>

<script>
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Track',
        props: {
            track: Object,
        },
        components: {
            Link,
        },
        emits: ['play'],
        methods: {
            deleteTrack() {
                this.$inertia.delete(route('tracks.destroy', { track: this.track.uuid }));
            }
        },
    }
</script>
