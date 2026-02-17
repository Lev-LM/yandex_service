<script setup>
import { Link, usePage } from '@inertiajs/vue3';
const page = usePage();
</script>

<template>
    <div class="flex min-h-screen bg-[#F8FAFC]">

        <aside class="w-[18%] bg-white border-r border-gray-100 flex flex-col">
            <div class="logo-section p-6">
                <div class="flex items-center gap-3">
                    <img src="/storage/Logo/Group%20188.png" alt="Logo" class="h-8 w-auto">
                    <span class="text-[22px] font-bold text-[#334155]">Daily Grow</span>
                </div>
            </div>

            <div class="px-6 mb-8 text-[18px] font-semibold text-[#64748B]">
                {{ page.props.auth.user?.name || 'Аккаунт' }}
            </div>

            <nav class="flex-1 px-4 space-y-2">
                <Link :href="route('dashboard')"
                    :class="route().current('dashboard') ? 'bg-blue-50 border-blue-100 shadow-sm' : 'bg-white border-transparent'"
                    class="flex items-center gap-4 px-4 py-4 rounded-2xl border transition-all hover:bg-gray-50 group">
                    <span class="text-[18px] font-medium text-[#334155]">Панель</span>
                </Link>

                <div class="pl-10 space-y-4 pt-2">
                    <Link :href="route('reviews.index')"
                        :class="{'text-blue-600 font-bold': route().current('reviews.index')}"
                        class="block text-[#64748B] hover:text-blue-600">Отзывы</Link>
                    <Link :href="route('dashboard')"
                        :class="{'text-blue-600 font-bold': route().current('dashboard')}"
                        class="block text-[#64748B] hover:text-blue-600">Настройка</Link>
                </div>
            </nav>
            <div class="p-6 text-xs text-gray-400">v. 1.0.2</div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-[70px] bg-white border-b border-gray-100 flex items-center justify-end px-8">
                <Link :href="route('logout')" method="post" as="button" class="text-sm font-medium text-gray-500 hover:text-red-600 flex items-center gap-2">
                    <span>Выйти</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                </Link>
            </header>

            <main class="p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
