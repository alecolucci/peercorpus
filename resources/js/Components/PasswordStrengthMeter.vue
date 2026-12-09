<template>
  <div class="mt-2 space-y-2.5" aria-live="polite">
    <!-- Barra de Progresso e Status Geral -->
    <div>
      <div class="flex justify-between items-center text-xs mb-1">
        <span class="text-gray-500 font-medium">
          {{ t('ui.password_strength.title') }}
        </span>
        <span :class="strengthConfig.textClass" class="font-semibold transition-colors">
          {{ strengthConfig.label }}
        </span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
        <div
          class="h-1.5 rounded-full transition-all duration-300"
          :class="strengthConfig.barClass"
          :style="{ width: strengthConfig.width }"
        ></div>
      </div>
    </div>

    <!-- Checklist das Regras em Tempo Real -->
    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
      <li
        v-for="rule in rules"
        :key="rule.id"
        class="flex items-center gap-1.5 transition-colors duration-200"
        :class="rule.passed ? 'text-emerald-600 font-medium' : 'text-gray-500'"
      >
        <!-- Ícone de Check (Atendido) -->
        <svg
          v-if="rule.passed"
          class="w-3.5 h-3.5 text-emerald-500 shrink-0"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2.5"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>

        <!-- Ícone de Círculo (Pendente) -->
        <svg
          v-else
          class="w-3.5 h-3.5 text-gray-300 shrink-0"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <circle cx="12" cy="12" r="9" />
        </svg>

        <span>{{ rule.label }}</span>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useTranslation } from '@/Composables/useTranslation';

const props = defineProps({
  password: {
    type: String,
    default: '',
  },
});

const { t } = useTranslation();

// Avalia cada regra sincronizada com o AppServiceProvider
const rules = computed(() => {
  const pwd = props.password || '';

  return [
    {
      id: 'length',
      label: t('ui.password_strength.rules.length'),
      passed: pwd.length >= 8,
    },
    {
      id: 'case',
      label: t('ui.password_strength.rules.case'),
      passed: /[a-z]/.test(pwd) && /[A-Z]/.test(pwd),
    },
    {
      id: 'number',
      label: t('ui.password_strength.rules.number'),
      passed: /\d/.test(pwd),
    },
    {
      id: 'symbol',
      label: t('ui.password_strength.rules.symbol'),
      passed: /[^A-Za-z0-9]/.test(pwd),
    },
  ];
});

// Conta quantas regras foram atendidas (0 a 4)
const passedCount = computed(() => rules.value.filter((r) => r.passed).length);

// Define cor, largura e texto da barra de força
const strengthConfig = computed(() => {
  if (!props.password) {
    return {
      label: t('ui.password_strength.waiting'),
      width: '0%',
      barClass: 'bg-gray-300',
      textClass: 'text-gray-400',
    };
  }

  switch (passedCount.value) {
    case 0:
    case 1:
      return {
        label: t('ui.password_strength.very_weak'),
        width: '25%',
        barClass: 'bg-red-500',
        textClass: 'text-red-600',
      };
    case 2:
      return {
        label: t('ui.password_strength.weak'),
        width: '50%',
        barClass: 'bg-orange-500',
        textClass: 'text-orange-600',
      };
    case 3:
      return {
        label: t('ui.password_strength.almost_strong'),
        width: '75%',
        barClass: 'bg-yellow-500',
        textClass: 'text-yellow-600',
      };
    case 4:
      return {
        label: t('ui.password_strength.strong'),
        width: '100%',
        barClass: 'bg-emerald-500',
        textClass: 'text-emerald-600',
      };
    default:
      return {
        label: '',
        width: '0%',
        barClass: 'bg-gray-300',
        textClass: 'text-gray-400',
      };
  }
});
</script>