// Single source of truth for the main navigation, shared by Navbar,
// MobileMenu and Footer. Keys resolve through the `nav.*` i18n namespace.
export const navLinks = [
  { key: 'home', path: '' },
  { key: 'about', path: '/about' },
  { key: 'solutions', path: '/solutions' },
  { key: 'products', path: '/zoho' },
  { key: 'services', path: '/services' },
  { key: 'portfolio', path: '/portfolio' },
  { key: 'resources', path: '/resources' },
  { key: 'contact', path: '/contact' },
];

// "About Us" dropdown. Labels resolve through `nav.menus.about.*`.
// All destinations are existing pages/sections — no new pages are implied.
export const aboutMenu = [
  { key: 'overview', path: '/about' },
  { key: 'why', path: '#why' },
  { key: 'approach', path: '#process' },
  { key: 'team', path: '/about' },
  { key: 'locations', path: '/contact' },
];

export const serviceFamilies = [
  { key: 'zoho', path: '/services#zoho-erp' },
  { key: 'software', path: '/services#sw-dev' },
  { key: 'ai', path: '/services/ai-automation' },
  { key: 'mobile', path: '/services/mobile-development' },
  { key: 'data', path: '/services#analytics' },
  { key: 'it', path: '/services#itservices' },
];

// Stable anchors (`need-*` ids) rendered on the Solutions page cards —
// keep in sync with the `solutions.items` order in the lang files.
export const solutionAnchors = [
  'disconnected-operations',
  'manual-processes',
  'website-need',
  'custom-software-need',
  'integration-gaps',
  'it-infrastructure',
  'support-answers', 'document-review', 'mobile-customers', 'field-work', 'reporting',
];

// Unified "Solutions" mega menu — detailed service groups replacing the former
// separate Solutions and Services menus. Each item carries its full i18n
// label path so desktop and mobile render identical wording; paths point to
// existing pages/anchors only.
//
// Groups:
//   zoho    — Zoho & ERP services (labels reuse nav.menu.service_items.*)
//   software— Software & web development (labels reuse swdev.items.*.title)
//   it      — IT solutions (labels reuse itservices.items.*.title;
//             "Custom Business Applications" is intentionally omitted here to
//             avoid duplicating Group B's custom software entries — the
//             service itself remains on the Services page)
export const solutionsMenu = [
  {
    key: 'zoho',
    heading: 'nav.solutions_menu.zoho_erp',
    items: [
      { key: 'implementation', label: 'nav.solutions_menu.zoho_items.implementation', path: '/services#service-implementation' },
      { key: 'customization', label: 'nav.solutions_menu.zoho_items.customization', path: '/services#service-customization' },
      { key: 'creator', label: 'nav.solutions_menu.zoho_items.creator', path: '/services#service-development' },
      { key: 'integrations', label: 'nav.solutions_menu.zoho_items.integrations', path: '/services#service-integration' },
      { key: 'automation', label: 'nav.solutions_menu.zoho_items.automation', path: '/services#service-automation' },
      { key: 'support', label: 'nav.solutions_menu.zoho_items.support', path: '/services#service-support' },
      { key: 'training', label: 'nav.solutions_menu.zoho_items.training', path: '/services#service-training' },
    ],
  },
  {
    key: 'software',
    heading: 'nav.solutions_menu.software_web',
    items: [
      { key: 'web-design', label: 'swdev.items.web-design.title', path: '/services#sw-web-design' },
      { key: 'corporate', label: 'swdev.items.corporate.title', path: '/services#sw-corporate' },
      { key: 'ecommerce', label: 'swdev.items.ecommerce.title', path: '/services#sw-ecommerce' },
      { key: 'custom-software', label: 'swdev.items.custom-software.title', path: '/services#sw-custom-software' },
      { key: 'web-apps', label: 'swdev.items.web-apps.title', path: '/services#sw-web-apps' },
      { key: 'internal-systems', label: 'swdev.items.internal-systems.title', path: '/services#sw-internal-systems' },
      { key: 'portals', label: 'swdev.items.portals.title', path: '/services#sw-portals' },
    ],
  },
  {
    key: 'it',
    heading: 'nav.solutions_menu.it_solutions',
    items: [
      { key: 'integration', label: 'itservices.items.integration.title', path: '/services#itservice-integration' },
      { key: 'automation', label: 'itservices.items.automation.title', path: '/services#itservice-automation' },
      { key: 'infrastructure', label: 'itservices.items.infrastructure.title', path: '/services#itservice-infrastructure' },
    ],
  },

];
