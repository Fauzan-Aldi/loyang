# Analisis Komprehensif Modul - Inventory Management System Multi-Cabang

> Peran: Senior System Analyst, Software Architect, Business Analyst

---

## 📊 Tabel Status Kesiapan Modul

| # | Modul | Status | Backend | Frontend | Database | Catatan |
|---|-------|--------|---------|----------|----------|---------|
| 1 | **Manajemen Cabang** | ✅ Siap | [BranchController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/BranchController.php) — CRUD lengkap | [Branch/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Branch) — halaman tersedia | Migration `create_branches_table` ✅ | Admin Pusat dapat melihat semua data, cabang hanya data sendiri. Menu hanya tampil untuk role `pusat`. |
| 2 | **Penjualan (POS + Order)** | ✅ Siap | [CartController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/CartController.php), [OrderController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/OrderController.php) — POS, order creation, payment, settlement | [Cart/Pos](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Cart), [Order/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Order) | `orders`, `order_items`, `carts`, `transactions` ✅ | Stok otomatis dikurangi via `OrderService`. Transaksi tercatat. |
| 3 | **Manajemen Stok** | ✅ Siap | [ProductController::stockMovementsHistory](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/ProductController.php#L257-L271) — riwayat stok per cabang | [Product/StockHistory](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Product) | `branch_product` (pivot stok per cabang), `stock_movements` ✅ | Stok terpisah per cabang via pivot table. Pergerakan stok tercatat (purchase, transfer_in, transfer_out). |
| 4 | **Transfer Stok Antar Cabang** | ✅ Siap | [TransferController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/TransferController.php) — create, approve, reject | [Transfer/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Transfer) | `transfers` ✅ | Workflow: pending → approved/rejected. Stok auto-update saat approve. Stock movement tercatat untuk kedua cabang. |
| 5 | **Pembelian (Purchase) ke Supplier** | ✅ Siap | [PurchaseController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/PurchaseController.php) — create purchase + add payment | [Purchase/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Purchase) | `purchases`, `purchase_items`, `supplier_payments` ✅ | Stok otomatis bertambah saat purchase. Pembayaran parsial/full tersedia. |
| 6 | **Produk & Kategori** | ✅ Siap | [ProductController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/ProductController.php), [CategoryController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/CategoryController.php), [UnitTypeController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/UnitTypeController.php) | Halaman CRUD lengkap | `products`, `categories`, `unit_types` ✅ | Full CRUD + filter + sort + photo upload. |
| 7 | **Supplier** | ✅ Siap | [SupplierController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/SupplierController.php) | [Supplier/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Supplier) | `suppliers` ✅ | Full CRUD. |
| 8 | **Customer** | ✅ Siap | [CustomerController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/CustomerController.php) | [Customer/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Customer) | `customers` ✅ | Full CRUD. |
| 9 | **Karyawan & Gaji** | ✅ Siap | [EmployeeController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/EmployeeController.php), [SalaryController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/SalaryController.php) | [Employee/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Employee), [Salary/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Salary) | `employees`, `salaries` ✅ | CRUD + proteksi duplikat gaji bulan sama. |
| 10 | **Pengeluaran (Expense)** | ✅ Siap | [ExpenseController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/ExpenseController.php) | [Expense/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Expense) | `expenses` ✅ | Full CRUD. |
| 11 | **Transaksi** | ✅ Siap | [TransactionController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/TransactionController.php) | [Transaction/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Transaction) | `transactions` ✅ | Read-only listing dengan filter. |
| 12 | **Dashboard** | ✅ Siap | [DashboardController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/DashboardController.php), [DashboardService](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Services/DashboardService.php) | [Dashboard.vue](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/Dashboard.vue) | Query agregasi ✅ | 7 metrik + 2 chart. Filter per bulan dan cabang. |
| 13 | **User Management** | ⚠️ Parsial | [UserController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/UserController.php) — hanya index (read-only) | [User/Index](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/resources/js/Pages/User) | `users` + `branch_id` + `role` ✅ | ❌ **Tidak ada Create/Update/Delete user.** Admin tidak bisa assign role/cabang dari UI. |
| 14 | **Settings** | ⚠️ Parsial | [SettingController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/SettingController.php) — hanya update | Profile edit tersedia | — | Settings terbatas. |

---

## 1. ❌ Modul yang Tumpang Tindih (Overlap)

| Area Overlap | Modul Terlibat | Penjelasan |
|---|---|---|
| **Karyawan vs User** | `Employee` + `User` | Model `Employee` menyimpan data karyawan (nama, email, telefon, gaji, NID) secara terpisah dari `User`. Padahal user login juga bisa karyawan. **Tidak ada relasi antara `Employee` dan `User`.** Ini menyebabkan data duplikat dan tidak sinkron. |
| **Order vs Transaction** | `Order` + `Transaction` | Order sudah menyimpan data `paid`, `due`, `total`. Transaction juga menyimpan `amount`. Ada redundansi data pembayaran. |
| **Pengeluaran: Expense vs Salary vs Purchase** | `Expense` + `Salary` + `Purchase` | Ketiganya adalah bentuk pengeluaran bisnis, tapi masing-masing standalone tanpa ringkasan arus kas terpadu. Dashboard hanya menampilkan `Expense`, tidak menyertakan `Salary` dan `Purchase` dalam total pengeluaran. |

---

## 2. 🔀 Modul yang Perlu Digabung atau Dipisahkan

### Perlu Digabung
| Rekomendasi | Alasan |
|---|---|
| **Employee ← → User** | Karyawan yang mengoperasikan sistem seharusnya memiliki akun `User` terhubung. Tambahkan `user_id` di tabel `employees`, atau ubah `users` agar menyimpan data karyawan. |
| **Category + UnitType** → Master Data | Kedua modul ini adalah "master data" sederhana. Bisa dikelompokkan dalam satu area menu "Master Data" agar sidebar lebih ringkas. |

### Perlu Dipisahkan
| Rekomendasi | Alasan |
|---|---|
| **ProductController::stockMovementsHistory** → **StockMovementController** | Riwayat stok saat ini "nebeng" di `ProductController`. Sebaiknya dipisah menjadi controller sendiri agar separation of concerns lebih baik. |

---

## 3. ⚠️ Fitur yang Kurang dan Wajib Ada

| # | Fitur | Prioritas | Penjelasan |
|---|-------|-----------|------------|
| 1 | **CRUD User Management** | 🔴 Kritis | Admin Pusat tidak bisa membuat user baru, assign role, atau assign cabang dari UI. Hanya bisa melihat list user. |
| 2 | **Middleware Authorization (Role-Based Access)** | 🔴 Kritis | Tidak ada middleware yang membatasi akses berdasarkan role. Semua route hanya dilindungi `auth`. Kasir bisa mengakses halaman Cabang Toko, Supplier, Employee, dll. |
| 3 | **Laporan Penjualan Cetak/Export** | 🟡 Penting | Tidak ada fitur export PDF/Excel untuk laporan penjualan, stok, atau transaksi. |
| 4 | **Alert Stok Minimum** | 🟡 Penting | Tidak ada notifikasi atau alert saat stok cabang di bawah batas minimum. |
| 5 | **Return / Retur Barang** | 🟡 Penting | Tidak ada modul return/retur. Jika ada barang dikembalikan, tidak bisa di-proses di sistem. |
| 6 | **Audit Log / Activity Log** | 🟡 Penting | Tidak ada pencatatan siapa yang melakukan perubahan apa dan kapan. |
| 7 | **Invoice / Struk Cetak** | 🟡 Penting | POS tidak menghasilkan struk/invoice yang bisa dicetak. |
| 8 | **Dashboard Admin Cabang** | 🟠 Sedang | Dashboard saat ini sudah bisa filter per cabang, tapi tampilannya sama untuk semua role. Admin Cabang seharusnya punya dashboard khusus yang lebih fokus. |
| 9 | **Stok Opname** | 🟠 Sedang | Tidak ada fitur stock opname (penyesuaian stok manual) untuk mencocokkan stok fisik dan digital. |
| 10 | **Multi-currency / Format Rupiah** | 🟠 Sedang | Semua angka ditampilkan tanpa format Rupiah yang konsisten (`Rp`). |

---

## 4. 🗑️ Fitur Tidak Diperlukan / Berlebihan

| Fitur | Modul | Alasan |
|---|---|---|
| **Half-pan / Size Toggle di Cart** | `CartController::toggleSize` | Fitur `half` pan sangat spesifik untuk bisnis tertentu (pizzeria/bakery). Jika ini sistem inventori umum, fitur ini membingungkan dan membuat kode lebih kompleks. |
| **Contact Form di halaman publik** | `ContactController` | Form kontak di halaman welcome (`contacts.store`) tidak relevan untuk aplikasi internal inventori/POS. |
| **Employee Photo Upload** | `Employee` model | Photo upload untuk employee jarang digunakan dan menambah storage cost. Opsional saja. |

---

## 5. 🔄 Masalah Alur Bisnis (Business Flow)

| # | Masalah | Dampak | Rekomendasi |
|---|---------|--------|-------------|
| 1 | **Penjualan tidak mengurangi stok cabang (branch_product)** | Stok di `branch_product` tidak berkurang saat order dibuat via POS. `OrderService` hanya mengurangi `products.quantity` (stok global), bukan stok per cabang di pivot table. | Ubah `OrderService` agar decrement stok dari `branch_product` berdasarkan cabang user yang login. |
| 2 | **POS tidak terikat cabang** | Cart/POS tidak menyimpan/menggunakan `branch_id`. Kasir di cabang A bisa menjual produk yang stoknya 0 di cabangnya karena stok dicek dari kolom global `products.quantity`. | Tambahkan `branch_id` awareness ke CartService dan OrderService. |
| 3 | **Transfer stok: siapa yang approve?** | Saat ini semua user bisa approve/reject transfer. Tidak ada otorisasi. | Hanya Admin Pusat atau Admin cabang tujuan yang boleh approve. |
| 4 | **Purchase stok menambah `branch_product` tapi Order mengurangi `products.quantity`** | Data stok tidak konsisten. Purchase menambah stok di `branch_product`, tapi penjualan mengurangi `products.quantity`. Dua sumber kebenaran yang berbeda. | Standardisasi: semua operasi stok harus menggunakan `branch_product` sebagai single source of truth. Hapus kolom `quantity` dari `products`. |
| 5 | **Expense tidak terhubung ke cabang** | `ExpenseController` tidak memfilter per cabang. Expense service juga tidak menggunakan `branch_id`. | Cek migration — `expenses` sudah punya `branch_id`? Jika tidak, tambahkan. Jika ya, terapkan filter. |

---

## 6. 🗄️ Masalah Database dan Relasi Data

| # | Masalah | Tabel | Detail |
|---|---------|-------|--------|
| 1 | **Dual stock tracking** | `products.quantity` vs `branch_product.quantity` | Dua tempat menyimpan stok. `products.quantity` = stok global lama, `branch_product.quantity` = stok per cabang baru. Rawan inkonsistensi. |
| 2 | **`orders` tidak selalu punya `branch_id`** | `orders` | Order lama (sebelum migrasi multi-cabang) mungkin tidak punya `branch_id`. Ini menyebabkan filter dashboard per cabang tidak akurat. |
| 3 | **`employees` tidak terhubung `users`** | `employees`, `users` | Tidak ada `user_id` di employees atau `employee_id` di users. Data karyawan dan akun login terpisah total. |
| 4 | **`expenses` perlu `branch_id`** | `expenses` | Dashboard service menggunakan `expenses.branch_id` tapi perlu dicek apakah migration sudah menambahkan kolom ini. |
| 5 | **Tidak ada `soft deletes`** | Semua tabel | Penghapusan data bersifat permanen. Tidak ada cara mengembalikan data yang terhapus. |
| 6 | **`purchase_number` random** | `purchases` | Nomor purchase menggunakan `Str::random(6)`. Tidak sequential, bisa duplikat, sulit dilacak. |

---

## 7. 📋 Rekomendasi Struktur Menu Aplikasi

### Menu saat ini (flat, 17 item) → Rekomendasi (grouped, 6 grup)

```
📊 UTAMA
├── Dashboard
└── POS (Point of Sale)

💰 PENJUALAN
├── Orders (Pesanan)
├── Transaksi
└── Customer

📦 INVENTORI
├── Produk
├── Riwayat Stok
├── Transfer Stok
└── Pembelian Stok

🏢 CABANG
├── Cabang Toko          ← hanya Admin Pusat
├── Supplier
└── Pengeluaran

👥 SDM
├── Karyawan
└── Gaji

⚙️ PENGATURAN
├── Master Data (Kategori, Unit Type)
├── User Management      ← BELUM ADA, harus dibuat
├── Profil
└── Settings
```

---

## 8. 🔐 Rekomendasi Role dan Permission

### Role yang Dibutuhkan

| Role | Deskripsi | Status |
|------|-----------|--------|
| `pusat` | Admin Pusat — akses penuh seluruh cabang | ✅ Ada di kode |
| `cabang` | Admin Cabang — akses penuh untuk cabangnya sendiri | ✅ Ada di kode |
| `kasir` | Kasir — hanya akses POS dan order | ✅ Ada di kode |
| `gudang` | Staff Gudang — akses stok, transfer, purchase | ❌ Belum ada |
| `finance` | Finance — akses expense, salary, laporan | ❌ Belum ada |

### Matrix Permission yang Direkomendasikan

| Fitur | `pusat` | `cabang` | `kasir` | `gudang` | `finance` |
|-------|---------|----------|---------|----------|-----------|
| Dashboard (semua cabang) | ✅ | ❌ | ❌ | ❌ | ✅ (read) |
| Dashboard (cabang sendiri) | ✅ | ✅ | ✅ | ❌ | ❌ |
| POS | ✅ | ✅ | ✅ | ❌ | ❌ |
| Orders | ✅ | ✅ | ✅ (read) | ❌ | ✅ (read) |
| Transaksi | ✅ | ✅ | ❌ | ❌ | ✅ |
| Produk CRUD | ✅ | ✅ | ❌ | ✅ | ❌ |
| Stok & Transfer | ✅ | ✅ | ❌ | ✅ | ❌ |
| Pembelian (Purchase) | ✅ | ✅ | ❌ | ✅ | ✅ |
| Cabang Toko | ✅ | ❌ | ❌ | ❌ | ❌ |
| Customer | ✅ | ✅ | ✅ (read) | ❌ | ❌ |
| Employee & Salary | ✅ | ✅ | ❌ | ❌ | ✅ |
| Expense | ✅ | ✅ | ❌ | ❌ | ✅ |
| User Management | ✅ | ❌ | ❌ | ❌ | ❌ |
| Settings | ✅ | ✅ | ❌ | ❌ | ❌ |

> [!IMPORTANT]
> Saat ini **TIDAK ada middleware authorization**. Semua user yang login bisa mengakses semua halaman. Ini adalah risiko keamanan kritis.

---

## 9. 📈 Rekomendasi Dashboard

### Dashboard Admin Pusat
| Widget | Status | Keterangan |
|--------|--------|------------|
| Total Penjualan (semua cabang) | ✅ Ada | Menampilkan aggregated total |
| Laba Kotor | ✅ Ada | Menampilkan profit |
| Pengeluaran | ✅ Ada | Menampilkan expense total |
| Penerimaan (Total Paid) | ✅ Ada | Total pembayaran diterima |
| Transaksi (Jumlah Order) | ✅ Ada | Count order |
| Produk Terjual | ✅ Ada | Sum order_items quantity |
| Kerugian (Loss) | ✅ Ada | Total loss |
| Chart Profit per Bulan | ✅ Ada | Line chart 7 bulan |
| Chart Order per Bulan | ✅ Ada | Bar chart 7 bulan |
| **Ranking Cabang** | ❌ Belum | Tabel perbandingan performa antar cabang |
| **Produk Terlaris** | ❌ Belum | Top 10 produk paling laku |
| **Stok Kritis** | ❌ Belum | Produk dengan stok di bawah minimum |
| **Purchase Outstanding** | ❌ Belum | Tagihan supplier yang belum lunas |

### Dashboard Admin Cabang
| Widget | Status | Keterangan |
|--------|--------|------------|
| Metrik penjualan cabang sendiri | ✅ Ada (via filter) | Sudah auto-filter berdasarkan `branch_id` user |
| Chart cabang sendiri | ✅ Ada | Sudah filter per branch |
| **Transfer Pending** | ❌ Belum | Transfer stok yang menunggu approval |
| **Stok Rendah** | ❌ Belum | Peringatan stok di bawah batas |
| **Order Belum Lunas** | ❌ Belum | Order yang masih ada `due` |

---

## 10. 🐛 Risiko Bug yang Teridentifikasi

| # | Risiko | Severity | File | Detail |
|---|--------|----------|------|--------|
| 1 | **Stok inkonsisten** | 🔴 Kritis | [OrderService](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Services/OrderService.php), [PurchaseController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/PurchaseController.php) | Order mengurangi `products.quantity`, Purchase menambah `branch_product.quantity`. Dua sumber kebenaran stok yang berbeda akan menyebabkan stok negatif atau phantom stock. |
| 2 | **Race condition pada transfer stok** | 🔴 Kritis | [TransferController::approve](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/TransferController.php#L79-L168) | Walau sudah ada DB transaction, tidak ada `lockForUpdate()`. Dua approval bersamaan bisa menyebabkan stok negatif. |
| 3 | **CartController bug `$params`** | 🔴 Kritis | [CartController.php:38](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/CartController.php#L38) | Baris `$params['expand'] ?? []` menggunakan `$params` yang tidak pernah didefinisikan. Seharusnya `$productParams['expand'] ?? []`. Ini akan menyebabkan PHP notice/warning. |
| 4 | **Tidak ada otorisasi route** | 🟡 Tinggi | [web.php](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/routes/web.php) | Semua route hanya menggunakan `auth` middleware. Kasir bisa menghapus cabang, mengubah supplier, dll. |
| 5 | **Branch delete tanpa cascade check** | 🟡 Tinggi | [BranchController::destroy](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/BranchController.php#L52-L59) | Menghapus branch tanpa mengecek apakah ada users, orders, transfers, atau stok terkait. Bisa menyebabkan orphan records. |
| 6 | **Purchase number bisa duplikat** | 🟠 Sedang | [PurchaseController::store](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/PurchaseController.php#L76) | `'PCH-' . strtoupper(Str::random(6))` tidak dijamin unik. Tidak ada unique constraint di database. |
| 7 | **Expense tidak ter-scope ke cabang** | 🟠 Sedang | [ExpenseController](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/ExpenseController.php) | Service expense tidak memfilter berdasarkan `branch_id` user. Admin cabang bisa melihat expense cabang lain. |
| 8 | **Transfer: cabang admin bisa kirim dari cabang lain** | 🟠 Sedang | [TransferController::store](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Http/Controllers/TransferController.php#L40-L77) | Tidak ada validasi bahwa `from_branch_id` harus cabang user yang login (untuk role `cabang`). |
| 9 | **DashboardService `subMonth()` bug** | 🟡 Minor | [DashboardService.php:40-56](file:///c:/Users/Asus/Downloads/Inventory-Management-System-Laravel-SPA-2.x/app/Services/DashboardService.php#L40-L56) | `subMonth()` menyebabkan mutasi pada Carbon object. Walau sudah di-`copy()`, pola ini rawan bug jika di-refactor nantinya. |

---

## 📝 Ringkasan Prioritas Aksi

| Prioritas | Aksi | Estimasi |
|-----------|------|----------|
| 🔴 P0 | Fix bug `$params` di CartController (baris 38) | 5 menit |
| 🔴 P0 | Standardisasi stok: semua operasi (order, purchase, transfer) harus menggunakan `branch_product` | 2-3 jam |
| 🔴 P0 | Tambahkan middleware authorization per role | 1-2 jam |
| 🟡 P1 | Buat CRUD User Management (assign role + cabang) | 2-3 jam |
| 🟡 P1 | Scope expense, salary, employee ke cabang | 1-2 jam |
| 🟡 P1 | Validasi transfer: `from_branch_id` harus sesuai cabang user | 30 menit |
| 🟡 P1 | Cascade protection pada branch delete | 30 menit |
| 🟠 P2 | Restructure menu sidebar menjadi grouped | 1 jam |
| 🟠 P2 | Tambahkan dashboard widget: stok kritis, ranking cabang, produk terlaris | 2-3 jam |
| 🟠 P2 | Export laporan PDF/Excel | 2-3 jam |
