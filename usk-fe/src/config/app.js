/**
 * App Configuration
 * Easily customizable for different project types.
 * Change these values to rebrand the app.
 */
export default {
  // App identity
  appName: 'Warehouse',
  appTagline: 'Inventory Management System',
  appLogo: null, // set path to logo image, or null to use text

  // Sidebar navigation - add/remove/reorder items here
  navigation: [
    {
      name: 'Dashboard',
      path: '/',
      icon: 'dashboard',
    },
    {
      name: 'Categories',
      path: '/categories',
      icon: 'category',
    },
    {
      name: 'Products',
      path: '/products',
      icon: 'product',
    },
    {
      name: 'Suppliers',
      path: '/suppliers',
      icon: 'supplier',
    },
    {
      name: 'Inbound',
      path: '/transactions/in',
      icon: 'inbound',
    },
    {
      name: 'Outbound',
      path: '/transactions/out',
      icon: 'outbound',
    },
  ],

  // Theme colors (Tailwind classes)
  theme: {
    sidebarBg: 'bg-slate-800',
    sidebarText: 'text-slate-300',
    sidebarActiveText: 'text-white',
    sidebarActiveBg: 'bg-slate-700',
    headerBg: 'bg-white',
    primaryColor: 'indigo',  // used for buttons, links, accents
  },

  // API base URL
  apiBaseUrl: 'http://localhost:8000/api',
}
