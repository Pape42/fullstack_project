<template>
    <div>
        <nav class="bg-gray-800">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex flex-shrink-0 items-center">
                        <Link :href="route('home')">
                            <img class="h-8 w-auto" src="/images/spotify.png">
                        </Link>
                    </div>
                    <div class="hidden sm:ml-6 sm:block">
                    <div class="flex space-x-4">
                        <Link
                            :href="route('tracks.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('tracks.') ? 'text-white' : 'text-gray-500']"
                        >Mes musiques</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('playlists.index')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current().includes('playlists.') ? 'text-white' : 'text-gray-500']"
                        >Mes playlists</Link>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-md px-3 py-2 text-sm font-medium"
                            :class="[route().current() === 'dashboard' ? 'text-white' : 'text-gray-500']"
                        >Dashboard</Link>
                    </div>
                    </div>
                </div>
                <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0">
                    <template v-if="$page.props.auth.user">
                        <span class="text-white text-sm mr-4">{{ $page.props.auth.user.name }}</span>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="text-gray-300 hover:text-white text-sm"
                        >Déconnexion</Link>
                    </template>
                    <Link
                        v-else
                        :href="route('login')"
                        class="text-gray-300 hover:text-white text-sm"
                    >Connexion</Link>
                </div>
                </div>
            </div>
        </nav>

        <div class="px-16">
            <div class="flex justify-between items-center">
                <h4 class="text-3xl font-bold my-8">
                    <slot name="title" />
                </h4>
                <div>
                    <slot name="action" />
                </div>
            </div>
            <slot name="content" />
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';

export default {
    name: 'MusicLayout',
    components: {
        Link,
    }
}
</script>
