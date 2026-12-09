<template>
  <Head :title="t('projects.meta.title')" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          {{ t('projects.index.heading') }}
        </h2>
        <Link
          :href="route('projects.create')"
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition"
        >
          {{ t('projects.index.new_project') }}
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div
          v-if="projects.length === 0"
          class="bg-white p-8 text-center rounded-lg shadow-sm border border-gray-200"
        >
          <h3 class="text-lg font-medium text-gray-900">
            {{ t('projects.index.empty_title') }}
          </h3>
          <p class="mt-1 text-sm text-gray-500">
            {{ t('projects.index.empty_description') }}
          </p>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="project in projects"
            :key="project.id"
            class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col hover:shadow-md transition"
          >
            <div class="flex justify-between items-center mb-4 gap-2">
              <h3 class="text-lg font-bold text-gray-900 truncate" :title="project.title">
                {{ project.title }}
              </h3>
              <span
                  class="px-2 py-0.5 text-[10px] font-bold rounded-full uppercase tracking-wider"
                  :class="project.status === 'setup' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'"
                >
                  {{ statusLabel(project.status) }}
                </span>
            </div>

            <p class="text-sm text-gray-600 mb-4 line-clamp-2 flex-grow">
              {{ project.description || t('projects.index.no_description') }}
            </p>

            <div class="flex items-center text-sm text-gray-500 mb-4">
              <svg class="w-4 h-4 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              {{ t('projects.index.articles_count', { count: project.articles_count ?? 0 }) }}
            </div>

            <div class="flex gap-2 mt-auto pt-4 border-t border-gray-100">
              <Link
                :href="route('projects.show', project.id)"
                class="text-blue-600 hover:text-blue-800 text-sm font-medium flex-1 text-center"
              >
                {{ t('projects.index.open_panel') }}
              </Link>
              <Link
                v-if="project.can_edit"
                :href="route('projects.edit', project.id)"
                class="text-gray-500 hover:text-gray-700 text-sm font-medium px-2"
              >
                {{ t('projects.index.edit') }}
              </Link>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

defineProps({
  projects: Array,
});

const { t } = useTranslation();

const statusLabel = (status) => {
  if (!status) return '';
  const key = `projects.index.status.${status}`;
  const translated = t(key);
  return translated === key ? status : translated;
};
</script>