<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { 
    HomeIcon, 
    CubeIcon, 
    FireIcon,
    ChartBarIcon,
    Cog6ToothIcon,
    Bars3Icon,
    XMarkIcon,
    ArrowRightOnRectangleIcon,
} from '@heroicons/vue/24/outline';
import { useDark, useToggle } from '@vueuse/core';

const page = usePage();
const user = computed(() => page.props.auth.user);

const isDark = useDark();
const toggleDark = useToggle(isDark);

const sidebarOpen = ref(true);
const mobileSidebarOpen = ref(false);

const navigation = [
    { name: 'Dashboard', href: '/dashboard', icon: HomeIcon },
    { name: 'Beans', href: '/beans', icon: CubeIcon },
    { name: 'Roasting', href: '/roasts', icon: FireIcon },
    { name: 'Analytics', href: '/analytics', icon: ChartBarIcon },
];

const isActive = (href) => {
    return route().current().startsWith(href.substring(1));
};

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value;
};

const closeMobileSidebar = () => {
    mobileSidebarOpen.value = false;
};
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <!-- Mobile Sidebar Overlay -->
        <Transition
            enter-active-class="transition-opacity duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="mobileSidebarOpen"
                class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden"
                @click="closeMobileSidebar"
            />
        </Transition>

        <!-- Desktop Sidebar -->
        <aside
            :class="[
                'fixed top-0 left-0 z-40 h-screen transition-all duration-300 ease-in-out',
                sidebarOpen ? 'w-64' : 'w-20',
                'hidden lg:block',
            ]"
        >
            <div class="h-full flex flex-col bg-slate-900 border-r border-slate-800">
                <!-- Logo Section -->
                <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800">
                    <Transition
                        enter-active-class="transition-all duration-200"
                        enter-from-class="opacity-0 scale-95"
                        enter-to-class="opacity-100 scale-100"
                        leave-active-class="transition-all duration-200"
                        leave-from-class="opacity-100 scale-100"
                        leave-to-class="opacity-0 scale-95"
                        mode="out-in"
                    >
                        <div v-if="sidebarOpen" class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                                <FireIcon class="w-5 h-5 text-white" />
                            </div>
                            <span class="text-lg font-bold text-white">ROMS</span>
                        </div>
                        <div v-else class="flex justify-center w-full">
                            <div class="w-8 h-8 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                                <FireIcon class="w-5 h-5 text-white" />
                            </div>
                        </div>
                    </Transition>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        :class="[
                            'flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all duration-200 group',
                            isActive(item.href)
                                ? 'bg-amber-500 text-white shadow-lg shadow-amber-500/30'
                                : 'text-slate-400 hover:bg-slate-800 hover:text-white',
                        ]"
                    >
                        <component
                            :is="item.icon"
                            :class="[
                                'w-6 h-6 flex-shrink-0 transition-transform duration-200',
                                isActive(item.href) ? 'scale-110' : 'group-hover:scale-110',
                            ]"
                        />
                        <Transition
                            enter-active-class="transition-all duration-200"
                            enter-from-class="opacity-0 -translate-x-2"
                            enter-to-class="opacity-100 translate-x-0"
                            leave-active-class="transition-all duration-150"
                            leave-from-class="opacity-100 translate-x-0"
                            leave-to-class="opacity-0 -translate-x-2"
                        >
                            <span v-if="sidebarOpen" class="font-medium">{{ item.name }}</span>
                        </Transition>
                    </Link>
                </nav>

                <!-- User Section -->
                <div class="p-3 border-t border-slate-800">
                    <div
                        :class="[
                            'flex items-center space-x-3 px-3 py-2 rounded-lg bg-slate-800',
                            !sidebarOpen && 'justify-center',
                        ]"
                    >
                        <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-bold text-white">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </span>
                        </div>
                        <Transition
                            enter-active-class="transition-all duration-200"
                            enter-from-class="opacity-0"
                            enter-to-class="opacity-100"
                            leave-active-class="transition-all duration-150"
                            leave-from-class="opacity-100"
                            leave-to-class="opacity-0"
                        >
                            <div v-if="sidebarOpen" class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-white truncate">
                                    {{ user.name }}
                                </p>
                                <p class="text-xs text-slate-400 truncate">
                                    {{ user.email }}
                                </p>
                            </div>
                        </Transition>
                    </div>

                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        :class="[
                            'w-full mt-2 flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors',
                            'text-slate-400 hover:bg-red-500/10 hover:text-red-400',
                            !sidebarOpen && 'justify-center',
                        ]"
                    >
                        <ArrowRightOnRectangleIcon class="w-5 h-5" />
                        <span v-if="sidebarOpen" class="text-sm font-medium">Logout</span>
                    </Link>
                </div>

                <!-- Toggle Button -->
                <button
                    @click="toggleSidebar"
                    class="hidden lg:flex absolute -right-3 top-20 w-6 h-6 bg-slate-900 border-2 border-slate-700 rounded-full items-center justify-center text-slate-400 hover:text-amber-400 hover:border-amber-400 transition-colors"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2.5"
                        stroke="currentColor"
                        :class="['w-3 h-3 transition-transform duration-300', !sidebarOpen && 'rotate-180']"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>
            </div>
        </aside>

        <!-- Mobile Sidebar -->
        <Transition
            enter-active-class="transition-transform duration-300"
            enter-from-class="-translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transition-transform duration-200"
            leave-from-class="translate-x-0"
            leave-to-class="-translate-x-full"
        >
            <aside
                v-if="mobileSidebarOpen"
                class="fixed top-0 left-0 z-50 h-screen w-64 lg:hidden"
            >
                <div class="h-full flex flex-col bg-slate-900 border-r border-slate-800">
                    <!-- Mobile Header -->
                    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                                <FireIcon class="w-5 h-5 text-white" />
                            </div>
                            <span class="text-lg font-bold text-white">ROMS</span>
                        </div>
                        <button
                            @click="closeMobileSidebar"
                            class="p-2 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition-colors"
                        >
                            <XMarkIcon class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Mobile Navigation -->
                    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                        <Link
                            v-for="item in navigation"
                            :key="item.name"
                            :href="item.href"
                            @click="closeMobileSidebar"
                            :class="[
                                'flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-colors',
                                isActive(item.href)
                                    ? 'bg-amber-500 text-white'
                                    : 'text-slate-400 hover:bg-slate-800 hover:text-white',
                            ]"
                        >
                            <component :is="item.icon" class="w-6 h-6" />
                            <span class="font-medium">{{ item.name }}</span>
                        </Link>
                    </nav>

                    <!-- Mobile User Section -->
                    <div class="p-3 border-t border-slate-800">
                        <div class="flex items-center space-x-3 px-3 py-2 rounded-lg bg-slate-800">
                            <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center">
                                <span class="text-sm font-bold text-white">
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-white truncate">
                                    {{ user.name }}
                                </p>
                                <p class="text-xs text-slate-400 truncate">
                                    {{ user.email }}
                                </p>
                            </div>
                        </div>

                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="w-full mt-2 flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors text-slate-400 hover:bg-red-500/10 hover:text-red-400"
                        >
                            <ArrowRightOnRectangleIcon class="w-5 h-5" />
                            <span class="text-sm font-medium">Logout</span>
                        </Link>
                    </div>
                </div>
            </aside>
        </Transition>

        <!-- Main Content -->
        <div
            :class="[
                'transition-all duration-300 ease-in-out',
                sidebarOpen ? 'lg:ml-64' : 'lg:ml-20',
            ]"
        >
            <!-- Top Header -->
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 backdrop-blur-lg bg-white/80">
                <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <!-- Mobile Menu Button -->
                    <button
                        @click="mobileSidebarOpen = true"
                        class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors"
                    >
                        <Bars3Icon class="w-6 h-6" />
                    </button>

                    <!-- Page Title -->
                    <div class="flex-1 lg:flex-none">
                        <slot name="header">
                            <h1 class="text-xl font-bold text-slate-900">
                                {{ $page.props.pageTitle || 'Dashboard' }}
                            </h1>
                        </slot>
                    </div>

                    <!-- Header Actions -->
                    <div class="flex items-center space-x-3">
                        <slot name="actions" />
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8">
                <Transition
                    enter-active-class="transition-all duration-300"
                    enter-from-class="opacity-0 translate-y-4"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition-all duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                    mode="out-in"
                >
                    <slot />
                </Transition>
            </main>
        </div>
    </div>
</template>
