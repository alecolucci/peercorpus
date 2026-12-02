<template>
  <div
    class="inline-flex items-center gap-1 rounded-md border border-gray-200 bg-gray-50 p-1"
    role="group"
    :aria-label="t('ui.language.label')"
  >
    <button
      v-for="item in supportedLocales"
      :key="item"
      type="button"
      @click="switchLocale(item)"
      :title="t(`ui.language.${item}`)"
      :aria-label="t(`ui.language.${item}`)"
      :aria-pressed="locale === item"
      :class="[
        'inline-flex items-center justify-center rounded px-2 py-1 transition-all cursor-pointer',
        locale === item
          ? 'bg-white ring-2 ring-indigo-600 shadow-sm opacity-100'
          : 'opacity-60 hover:opacity-100 hover:bg-white/70'
      ]"
    >
      <!-- Bandeira do Brasil (pt_BR) -->
      <svg
        v-if="item === 'pt_BR'"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 28 20"
        class="h-4 w-6 rounded-[2px] shrink-0"
        aria-hidden="true"
      >
        <rect width="28" height="20" fill="#009B3A" />
        <polygon points="14,2.5 25.5,10 14,17.5 2.5,10" fill="#FFDF00" />
        <circle cx="14" cy="10" r="4.2" fill="#002776" />
        <path
          d="M9.9,9.2 A4.3,4.3 0 0,1 18.1,10.6"
          fill="none"
          stroke="#FFFFFF"
          stroke-width="1.1"
        />
      </svg>

      <!-- Bandeira dos EUA (en) -->
      <svg
        v-else-if="item === 'en'"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 28 20"
        class="h-4 w-6 rounded-[2px] shrink-0"
        aria-hidden="true"
      >
        <rect width="28" height="20" fill="#B22234" />
        <path
          d="M0,2.3 H28 M0,5.4 H28 M0,8.5 H28 M0,11.5 H28 M0,14.6 H28 M0,17.7 H28"
          stroke="#FFFFFF"
          stroke-width="1.54"
        />
        <rect width="12.5" height="10.8" fill="#3C3B6E" />
        <g fill="#FFFFFF">
          <circle cx="2.2" cy="2" r="0.7" />
          <circle cx="6.2" cy="2" r="0.7" />
          <circle cx="10.2" cy="2" r="0.7" />
          <circle cx="4.2" cy="3.8" r="0.7" />
          <circle cx="8.2" cy="3.8" r="0.7" />
          <circle cx="2.2" cy="5.6" r="0.7" />
          <circle cx="6.2" cy="5.6" r="0.7" />
          <circle cx="10.2" cy="5.6" r="0.7" />
          <circle cx="4.2" cy="7.4" r="0.7" />
          <circle cx="8.2" cy="7.4" r="0.7" />
          <circle cx="2.2" cy="9.2" r="0.7" />
          <circle cx="6.2" cy="9.2" r="0.7" />
          <circle cx="10.2" cy="9.2" r="0.7" />
        </g>
      </svg>

      <!-- Fallback caso adicione outro idioma no futuro -->
      <!-- <span v-else class="text-xs font-semibold text-gray-700">
        {{ t(`ui.language.${item}`) }}
      </span> -->
    </button>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { locale, supportedLocales, t } = useTranslation();

const switchLocale = (targetLocale) => {
  if (targetLocale === locale.value) return;

  router.post(route('locale.update'), { locale: targetLocale }, {
    preserveScroll: true,
  });
};
</script>