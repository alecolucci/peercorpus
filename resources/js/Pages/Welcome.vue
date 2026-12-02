<script setup>
import { Head, Link } from '@inertiajs/vue3';
import LanguageSwitcher from '@/Components/LanguageSwitcher.vue';
import { useTranslation } from '@/Composables/useTranslation';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

const { t } = useTranslation();
</script>

<template>
    <Head :title="t('welcome.meta.title')" />

    <div class="min-h-screen flex flex-col bg-gray-50 text-gray-800">
        <!-- Barra Superior -->
        <header class="bg-white border-b border-gray-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <!-- Identidade PeerCorpus -->
                <Link href="/" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        PC
                    </div>
                    <span class="font-bold text-lg tracking-tight text-gray-900">
                        Peer<span class="text-indigo-600">Corpus</span>
                    </span>
                </Link>

                <!-- Menu + Seletor de Idioma -->
                <nav v-if="canLogin" class="flex items-center gap-3 sm:gap-4">
                    <LanguageSwitcher />

                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition"
                    >
                        {{ t('welcome.nav.dashboard') }}
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="text-sm font-medium text-gray-600 hover:text-gray-900 px-2 py-1.5 transition"
                        >
                            {{ t('welcome.nav.login') }}
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition"
                        >
                            {{ t('welcome.nav.register') }}
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <!-- Conteúdo Principal -->
        <main class="flex-1">
            <!-- Hero -->
            <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-14 text-center">
                <span class="inline-block rounded-full bg-indigo-50 border border-indigo-100 px-3.5 py-1 text-xs font-semibold text-indigo-700 mb-5">
                    {{ t('welcome.hero.badge') }}
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    {{ t('welcome.hero.title') }}
                </h1>

                <p class="mt-5 text-base sm:text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    {{ t('welcome.hero.subtitle') }}
                </p>

                <!-- Ações Principais -->
                <div v-if="canLogin" class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="w-full sm:w-auto rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition"
                    >
                        {{ t('welcome.hero.cta_dashboard') }}
                    </Link>

                    <template v-else>
                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="w-full sm:w-auto rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition"
                        >
                            {{ t('welcome.hero.cta_primary') }}
                        </Link>

                        <Link
                            :href="route('login')"
                            class="w-full sm:w-auto rounded-md bg-white border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
                        >
                            {{ t('welcome.hero.cta_secondary') }}
                        </Link>
                    </template>
                </div>
            </section>

            <!-- Grade de Funcionalidades -->
            <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 text-center mb-8">
                    {{ t('welcome.features.section_title') }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card 1: Importação -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                        <div class="w-9 h-9 rounded-md bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-base mb-2">
                            {{ t('welcome.features.import.title') }}
                        </h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ t('welcome.features.import.description') }}
                        </p>
                    </div>

                    <!-- Card 2: Triagem -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                        <div class="w-9 h-9 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-base mb-2">
                            {{ t('welcome.features.screening.title') }}
                        </h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ t('welcome.features.screening.description') }}
                        </p>
                    </div>

                    <!-- Card 3: Codificação -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                        <div class="w-9 h-9 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-base mb-2">
                            {{ t('welcome.features.coding.title') }}
                        </h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ t('welcome.features.coding.description') }}
                        </p>
                    </div>

                    <!-- Card 4: Equipe -->
                    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                        <div class="w-9 h-9 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900 text-base mb-2">
                            {{ t('welcome.features.team.title') }}
                        </h3>
                        <p class="text-sm text-gray-600 leading-relaxed">
                            {{ t('welcome.features.team.description') }}
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Rodapé -->
        <footer class="bg-white border-t border-gray-200 py-6">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
                <span>{{ t('welcome.footer.tagline') }}</span>
                <span>&copy; {{ new Date().getFullYear() }} PeerCorpus</span>
            </div>
        </footer>
    </div>
</template>