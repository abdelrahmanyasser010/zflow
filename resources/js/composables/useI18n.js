import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function buildWhatsAppLink(number, message) {
  if (typeof number !== 'string' || !/^\d{8,15}$/.test(number)) {
    return null;
  }

  return `https://wa.me/${number}?text=${encodeURIComponent(message ?? '')}`;
}

export function useI18n() {
  const page = usePage();
  const t = (key) => key.split('.').reduce((o, k) => o?.[k], page.props.t) ?? key;
  const locale = computed(() => page.props.locale);
  const dir = computed(() => page.props.dir);
  const url = (p = '') => `/${locale.value}${p}`;
  const waLink = (msg) => {
    const whatsapp = page.props.whatsapp ?? {};
    return buildWhatsAppLink(whatsapp.number, msg ?? whatsapp.message);
  };
  return { t, locale, dir, url, waLink, page };
}
