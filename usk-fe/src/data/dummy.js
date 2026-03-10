/**
 * Dummy data for development without backend.
 * Replace with API calls when connecting to the backend.
 */

export const users = [
  { id: 1, name: 'Admin User', email: 'admin@warehouse.com', role: 'admin' },
  { id: 2, name: 'Manager User', email: 'manager@warehouse.com', role: 'manager' },
  { id: 3, name: 'Staff User', email: 'petugas@warehouse.com', role: 'petugas' },
]

export const categories = [
  { id: 1, name_category: 'Elektronik', created_at: '2026-01-15' },
  { id: 2, name_category: 'Furniture', created_at: '2026-01-16' },
  { id: 3, name_category: 'Alat Tulis', created_at: '2026-01-17' },
  { id: 4, name_category: 'Makanan & Minuman', created_at: '2026-02-01' },
  { id: 5, name_category: 'Pakaian', created_at: '2026-02-10' },
]

export const suppliers = [
  { id: 1, name: 'PT Maju Jaya', phone: '021-5551234', address: 'Jl. Industri No. 10, Jakarta' },
  { id: 2, name: 'CV Sumber Rezeki', phone: '031-4445678', address: 'Jl. Raya Darmo No. 25, Surabaya' },
  { id: 3, name: 'UD Berkah Sentosa', phone: '022-3339876', address: 'Jl. Cihampelas No. 88, Bandung' },
  { id: 4, name: 'PT Global Teknik', phone: '024-7772345', address: 'Jl. Pemuda No. 15, Semarang' },
]

export const products = [
  { id: 1, name: 'Laptop Asus ROG', category_id: 1, category: { name_category: 'Elektronik' }, stock: 25 },
  { id: 2, name: 'Monitor LG 24"', category_id: 1, category: { name_category: 'Elektronik' }, stock: 40 },
  { id: 3, name: 'Meja Kerja Minimalis', category_id: 2, category: { name_category: 'Furniture' }, stock: 15 },
  { id: 4, name: 'Kursi Ergonomis', category_id: 2, category: { name_category: 'Furniture' }, stock: 30 },
  { id: 5, name: 'Pensil 2B Faber', category_id: 3, category: { name_category: 'Alat Tulis' }, stock: 200 },
  { id: 6, name: 'Buku Tulis A5', category_id: 3, category: { name_category: 'Alat Tulis' }, stock: 150 },
  { id: 7, name: 'Keyboard Mechanical', category_id: 1, category: { name_category: 'Elektronik' }, stock: 60 },
  { id: 8, name: 'Rak Besi 5 Susun', category_id: 2, category: { name_category: 'Furniture' }, stock: 10 },
]

export const transactionsIn = [
  { id: 1, product_id: 1, product: { name: 'Laptop Asus ROG' }, qty: 10, supplier_id: 1, supplier: { name: 'PT Maju Jaya' }, datetime: '2026-03-01 09:00' },
  { id: 2, product_id: 2, product: { name: 'Monitor LG 24"' }, qty: 20, supplier_id: 1, supplier: { name: 'PT Maju Jaya' }, datetime: '2026-03-02 10:30' },
  { id: 3, product_id: 3, product: { name: 'Meja Kerja Minimalis' }, qty: 5, supplier_id: 2, supplier: { name: 'CV Sumber Rezeki' }, datetime: '2026-03-03 14:00' },
  { id: 4, product_id: 5, product: { name: 'Pensil 2B Faber' }, qty: 100, supplier_id: 3, supplier: { name: 'UD Berkah Sentosa' }, datetime: '2026-03-04 08:15' },
  { id: 5, product_id: 7, product: { name: 'Keyboard Mechanical' }, qty: 30, supplier_id: 4, supplier: { name: 'PT Global Teknik' }, datetime: '2026-03-05 11:00' },
]

export const transactionsOut = [
  { id: 1, product_id: 1, product: { name: 'Laptop Asus ROG' }, qty: 3, destination: 'Kantor Cabang Jakarta', datetime: '2026-03-02 13:00' },
  { id: 2, product_id: 5, product: { name: 'Pensil 2B Faber' }, qty: 50, destination: 'Sekolah SDN 01', datetime: '2026-03-03 09:30' },
  { id: 3, product_id: 4, product: { name: 'Kursi Ergonomis' }, qty: 10, destination: 'Kantor Pusat', datetime: '2026-03-04 15:00' },
  { id: 4, product_id: 2, product: { name: 'Monitor LG 24"' }, qty: 5, destination: 'Lab Komputer', datetime: '2026-03-05 10:00' },
]
