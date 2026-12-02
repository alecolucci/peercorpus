import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

function getByPath(obj, path) {
  return path.split('.').reduce((acc, key) => (acc && acc[key] !== undefined ? acc[key] : undefined), obj);
}

export function useTranslation() {
  const page = usePage();

  const locale = computed(() => page.props.locale || 'pt_BR');
  const supportedLocales = computed(() => page.props.supportedLocales || ['pt_BR', 'en']);
  const translations = computed(() => page.props.translations || {});

  const t = (key, replacements = {}) => {
    let value = getByPath(translations.value, key);

    if (typeof value !== 'string') {
      return key;
    }

    Object.entries(replacements).forEach(([placeholder, replacement]) => {
      value = value.replaceAll(`:${placeholder}`, String(replacement));
    });

    return value;
  };

  return {
    locale,
    supportedLocales,
    t,
  };
}