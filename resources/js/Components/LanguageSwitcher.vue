<template>
  <div class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 p-0.5 text-xs font-semibold">
    <button
      v-for="item in supportedLocales"
      :key="item"
      type="button"
      @click="switchLocale(item)"
      :class="[
        'px-2 py-1 rounded transition-colors',
        locale === item
          ? 'bg-indigo-600 text-white shadow-sm'
          : 'text-gray-600 hover:text-gray-900'
      ]"
    >
      {{ t(`language.${item}`) }}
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