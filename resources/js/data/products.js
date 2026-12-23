// Zoho product catalog powering the Products mega menu (desktop) and the
// mobile accordion. Category labels resolve through `nav.products_menu.categories.*`;
// product names are official product names (proper nouns — kept in English in
// every locale, as is standard on Zoho's own localized sites).
//
// `icon` points to the official Zoho application icon for each product, stored
// locally under public/images/zoho-apps/. The SVGs were extracted, unmodified,
// from Zoho's own product-icon sprite (zohowebstatic.com product-icons.svg) at
// the exact grid positions Zoho's site CSS maps to each product. All entries
// link to the Zoho ecosystem page until per-product pages exist.
const crm = { key: 'crm', name: 'Zoho CRM', abbr: 'CRM', color: '#E42527', icon: '/images/zoho-apps/crm.svg', site: 'https://www.zoho.com/crm/', path: '/zoho/crm' };
const bigin = { key: 'bigin', name: 'Zoho Bigin', abbr: 'B', color: '#F2622E', icon: '/images/zoho-apps/bigin.svg', site: 'https://www.zoho.com/bigin/' };
const campaigns = { key: 'campaigns', name: 'Zoho Campaigns', abbr: 'Cp', color: '#D64560', icon: '/images/zoho-apps/campaigns.svg', site: 'https://www.zoho.com/campaigns/' };
const social = { key: 'social', name: 'Zoho Social', abbr: 'So', color: '#EE5A36', icon: '/images/zoho-apps/social.svg', site: 'https://www.zoho.com/social/' };
const salesiq = { key: 'salesiq', name: 'Zoho SalesIQ', abbr: 'IQ', color: '#F2732F', icon: '/images/zoho-apps/salesiq.svg', site: 'https://www.zoho.com/salesiq/' };
const forms = { key: 'forms', name: 'Zoho Forms', abbr: 'Fm', color: '#3E8EDE', icon: '/images/zoho-apps/forms.svg', site: 'https://www.zoho.com/forms/' };
const survey = { key: 'survey', name: 'Zoho Survey', abbr: 'Sv', color: '#38A7C3', icon: '/images/zoho-apps/survey.svg', site: 'https://www.zoho.com/survey/' };
const bookings = { key: 'bookings', name: 'Zoho Bookings', abbr: 'Bk', color: '#25B99A', icon: '/images/zoho-apps/bookings.svg', site: 'https://www.zoho.com/bookings/' };

const books = { key: 'books', name: 'Zoho Books', abbr: 'Bo', color: '#1F9D5D', icon: '/images/zoho-apps/books.svg', site: 'https://www.zoho.com/books/', path: '/zoho/books' };
const inventory = { key: 'inventory', name: 'Zoho Inventory', abbr: 'In', color: '#2E8C46', icon: '/images/zoho-apps/inventory.svg', site: 'https://www.zoho.com/inventory/' };
const invoice = { key: 'invoice', name: 'Zoho Invoice', abbr: 'Iv', color: '#29A574', icon: '/images/zoho-apps/invoice.svg', site: 'https://www.zoho.com/invoice/' };
const expense = { key: 'expense', name: 'Zoho Expense', abbr: 'Ex', color: '#E8930C', icon: '/images/zoho-apps/expense.svg', site: 'https://www.zoho.com/expense/' };
const billing = { key: 'billing', name: 'Zoho Billing', abbr: 'Bi', color: '#0E9BC0', icon: '/images/zoho-apps/billing.svg', site: 'https://www.zoho.com/billing/' };

const desk = { key: 'desk', name: 'Zoho Desk', abbr: 'Dk', color: '#1565B7', icon: '/images/zoho-apps/desk.svg', site: 'https://www.zoho.com/desk/' };
const assist = { key: 'assist', name: 'Zoho Assist', abbr: 'As', color: '#C4392F', icon: '/images/zoho-apps/assist.svg', site: 'https://www.zoho.com/assist/' };
const lens = { key: 'lens', name: 'Zoho Lens', abbr: 'Ln', color: '#4A58B5', icon: '/images/zoho-apps/lens.svg', site: 'https://www.zoho.com/lens/' };

const projects = { key: 'projects', name: 'Zoho Projects', abbr: 'Pj', color: '#3CA954', icon: '/images/zoho-apps/projects.svg', site: 'https://www.zoho.com/projects/' };
const workdrive = { key: 'workdrive', name: 'Zoho WorkDrive', abbr: 'WD', color: '#1D9C92', icon: '/images/zoho-apps/workdrive.svg', site: 'https://www.zoho.com/workdrive/' };
const cliq = { key: 'cliq', name: 'Zoho Cliq', abbr: 'Cq', color: '#26B0A2', icon: '/images/zoho-apps/cliq.svg', site: 'https://www.zoho.com/cliq/' };
const meeting = { key: 'meeting', name: 'Zoho Meeting', abbr: 'Mt', color: '#1665B0', icon: '/images/zoho-apps/meeting.svg', site: 'https://www.zoho.com/meeting/' };

const people = { key: 'people', name: 'Zoho People', abbr: 'Pe', color: '#6653C9', icon: '/images/zoho-apps/people.svg', site: 'https://www.zoho.com/people/' };
const recruit = { key: 'recruit', name: 'Zoho Recruit', abbr: 'Rc', color: '#D1487C', icon: '/images/zoho-apps/recruit.svg', site: 'https://www.zoho.com/recruit/' };

const fsm = { key: 'fsm', name: 'Zoho FSM', abbr: 'FS', color: '#0D8A78', icon: '/images/zoho-apps/fsm.svg', site: 'https://www.zoho.com/fsm/' };

const creator = { key: 'creator', name: 'Zoho Creator', abbr: 'Cr', color: '#E2502B', icon: '/images/zoho-apps/creator.svg', site: 'https://www.zoho.com/creator/', path: '/zoho/creator' };
const flow = { key: 'flow', name: 'Zoho Flow', abbr: 'Fl', color: '#0B6DB5', icon: '/images/zoho-apps/flow.svg', site: 'https://www.zoho.com/flow/' };
const analytics = { key: 'analytics', name: 'Zoho Analytics', abbr: 'An', color: '#F29B1B', icon: '/images/zoho-apps/analytics.svg', site: 'https://www.zoho.com/analytics/' };

// Zoho enterprise suites (bundles) — several apps under one license. Icons are
// official Zoho bundle artwork extracted from Zoho's product-icon sprite; `site`
// links are the official bundle pages (all verified live). Until ZFlow publishes
// its own detail pages, "Explore" actions lead to these official destinations.
export const productBundles = [
  { key: 'one',       name: 'Zoho One',           icon: '/images/zoho-bundles/one.svg',       site: 'https://www.zoho.com/one/' },
  { key: 'workplace', name: 'Zoho Workplace',     icon: '/images/zoho-bundles/workplace.svg', site: 'https://www.zoho.com/workplace/' },
  { key: 'crmplus',   name: 'Zoho CRM Plus',      icon: '/images/zoho-bundles/crmplus.svg',   site: 'https://www.zoho.com/crmplus/' },
  { key: 'fplus',     name: 'Zoho Finance Plus',  icon: '/images/zoho-bundles/fplus.svg',     site: 'https://www.zoho.com/financeplus/' },
  { key: 'pplus',     name: 'Zoho People Plus',   icon: '/images/zoho-bundles/pplus.svg',     site: 'https://www.zoho.com/peopleplus/' },
  { key: 'mplus',     name: 'Zoho Marketing Plus',icon: '/images/zoho-bundles/mplus.svg',     site: 'https://www.zoho.com/marketingplus/' },
];

export const productCategories = [
  { key: 'sales', products: [crm, bigin, campaigns, social, salesiq, forms, survey, bookings] },
  { key: 'finance', products: [books, inventory, invoice, expense, billing] },
  { key: 'service', products: [desk, assist, lens] },
  { key: 'collaboration', products: [projects, workdrive, cliq, meeting] },
  { key: 'hr', products: [people, recruit] },
  { key: 'operations', products: [inventory, fsm, projects] },
  { key: 'developer', products: [creator, flow, analytics] },
];
