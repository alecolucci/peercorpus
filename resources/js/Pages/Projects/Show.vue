<template>
  <Head :title="t('projects.meta.show_title', { title: project.title })" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center gap-4">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ project.title }}</h2>
          <p class="text-sm text-gray-500 mt-1">
            {{ t('projects.show.status_label', { status: statusLabel(project.status) }) }}
          </p>
        </div>

        <div class="flex items-center gap-3">
          <Link
            :href="route('projects.team.index', project.id)"
            class="text-gray-700 hover:bg-gray-200 bg-gray-100 px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-2"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            {{ t('projects.show.team') }}
          </Link>

          <button
            v-if="project.owner_id === $page.props.auth.user.id"
            type="button"
            @click="deleteProject"
            class="text-red-600 hover:bg-red-50 px-4 py-2 rounded-md text-sm font-medium transition"
          >
            {{ t('projects.show.delete_project') }}
          </button>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

          <!-- Coluna Principal -->
          <div class="lg:col-span-2 flex flex-col gap-6">

            <!-- Visão Geral -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
              <h3 class="text-lg font-medium text-gray-900 mb-2">
                {{ t('projects.show.overview.title') }}
              </h3>
              <p class="text-gray-600 mb-6">
                {{ project.description || t('projects.show.overview.no_description') }}
              </p>

              <div class="grid grid-cols-3 gap-4 border-t border-gray-100 pt-6">
                <div class="text-center">
                  <span class="block text-2xl font-bold text-blue-600">{{ project.articles_count || 0 }}</span>
                  <span class="text-xs text-gray-500 uppercase tracking-wide">
                    {{ t('projects.show.overview.imported') }}
                  </span>
                </div>
                <div class="text-center border-l border-gray-100">
                  <span class="block text-2xl font-bold text-indigo-600">{{ triagedCount }}</span>
                  <span class="text-xs text-gray-500 uppercase tracking-wide">
                    {{ t('projects.show.overview.triaged') }}
                  </span>
                </div>
                <div class="text-center border-l border-gray-100">
                  <span class="block text-2xl font-bold text-emerald-600">{{ project.coded_count || 0 }}</span>
                  <span class="text-xs text-gray-500 uppercase tracking-wide">
                    {{ t('projects.show.overview.coded') }}
                  </span>
                </div>
              </div>
            </div>

            <!-- ETAPA 1: Widget de Triagem (Screening) -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
              <div class="flex justify-between items-start mb-4">
                <div>
                  <h3 class="text-lg font-medium text-gray-900">
                    {{ t('projects.show.screening.title') }}
                  </h3>
                  <p class="text-sm text-gray-500 mt-1">
                    {{ t('projects.show.screening.subtitle') }}
                  </p>
                </div>
                <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                  {{ t('projects.show.screening.step') }}
                </span>
              </div>

              <div class="my-6 bg-gray-50 p-4 rounded-md border border-gray-100">
                <div class="flex justify-between text-sm mb-2">
                  <span class="font-medium text-gray-700">
                    {{ t('projects.show.screening.team_progress') }}
                  </span>
                  <span class="text-gray-500">
                    {{ t('projects.show.screening.completed_percent', { percent: triageProgress }) }}
                  </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-3">
                  <div
                    class="bg-indigo-600 h-2.5 rounded-full transition-all"
                    :style="{ width: triageProgress + '%' }"
                  ></div>
                </div>

                <div class="flex justify-between text-xs text-gray-500 mt-2">
                  <span>
                    {{ t('projects.show.screening.remaining_pending', { count: project.pending_count || 0 }) }}
                  </span>
                  <span class="text-green-600">
                    {{ t('projects.show.screening.accepted_count', { count: project.included_count || 0 }) }}
                  </span>
                  <span class="text-red-600">
                    {{ t('projects.show.screening.rejected_count', { count: project.excluded_count || 0 }) }}
                  </span>
                </div>
              </div>

              <div class="flex justify-end gap-3">
                <Link
                  :href="route('projects.screening', project.id)"
                  class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 transition focus:ring-2 focus:ring-indigo-500"
                  :class="{ 'opacity-50 pointer-events-none': !project.articles_count }"
                >
                  {{ project.pending_count > 0 ? t('projects.show.screening.continue_screening') : t('projects.show.screening.access_reviews') }}
                </Link>
              </div>
            </div>

            <!-- ETAPA 2: Widget de Codificação Qualitativa -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
              <div class="flex justify-between items-start mb-4">
                <div>
                  <h3 class="text-lg font-medium text-gray-900">
                    {{ t('projects.show.coding.title') }}
                  </h3>
                  <p class="text-sm text-gray-500 mt-1">
                    {{ t('projects.show.coding.subtitle') }}
                  </p>
                </div>
                <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                  {{ t('projects.show.coding.step') }}
                </span>
              </div>

              <div class="my-6 bg-gray-50 p-4 rounded-md border border-gray-100">
                <div class="flex justify-between text-sm mb-2">
                  <span class="font-medium text-gray-700">
                    {{ t('projects.show.coding.analysis_progress') }}
                  </span>
                  <span class="text-gray-500">
                    {{ t('projects.show.coding.completed_percent', { percent: codedProgress }) }}
                  </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-3">
                  <div
                    class="bg-emerald-500 h-2.5 rounded-full transition-all"
                    :style="{ width: codedProgress + '%' }"
                  ></div>
                </div>

                <div class="flex justify-between text-xs text-gray-500 mt-2">
                  <span>
                    {{ t('projects.show.coding.approved_in_screening', { count: project.included_count || 0 }) }}
                  </span>
                  <span class="text-emerald-600">
                    {{ t('projects.show.coding.analyzed_count', { count: project.coded_count || 0 }) }}
                  </span>
                </div>
              </div>

              <div class="flex justify-end gap-3">
                <Link
                  :href="route('projects.coding', project.id)"
                  class="px-4 py-2 bg-emerald-600 text-white rounded-md text-sm font-medium hover:bg-emerald-700 transition focus:ring-2 focus:ring-emerald-500"
                  :class="{ 'opacity-50 pointer-events-none': !project.included_count }"
                >
                  {{ t('projects.show.coding.access_codebook') }}
                </Link>
              </div>
            </div>

          </div>

          <!-- Coluna Lateral: Importador -->
          <div class="lg:col-span-1">
            <ArticleImporter :project-id="project.id" />
          </div>

        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ArticleImporter from '@/Components/ArticleImporter.vue';
import { useTranslation } from '@/Composables/useTranslation';

const props = defineProps({
  project: Object,
});

const { t } = useTranslation();

const statusLabel = (status) => {
  if (!status) return '';
  const key = `projects.index.status.${status}`;
  const translated = t(key);
  return translated === key ? status : translated;
};

// Cálculos da Triagem (Screening - Etapa 1)
const triagedCount = computed(() => {
  return (props.project.included_count || 0) + (props.project.excluded_count || 0);
});

const triageProgress = computed(() => {
  const total = props.project.articles_count || 0;
  if (total === 0) return 0;
  return Math.round((triagedCount.value / total) * 100);
});

// Cálculos da Codificação (Codebook - Etapa 2)
const codedProgress = computed(() => {
  const totalIncluded = props.project.included_count || 0;
  if (totalIncluded === 0) return 0;
  return Math.round(((props.project.coded_count || 0) / totalIncluded) * 100);
});

const deleteProject = () => {
  if (confirm(t('projects.show.delete_confirm'))) {
    router.delete(route('projects.destroy', props.project.id));
  }
};
</script>