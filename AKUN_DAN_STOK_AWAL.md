# Panduan Log In & Pengisian Data Awal (Batam Center, Nagoya, Batu Aji)

Saat ini database aplikasi telah dibersihkan dari data dummy kotor, lalu diisi dengan **3 Cabang Resmi** dan **3 Akun Kasir** yang terhubung langsung ke Admin Pusat.

---

## 1. Daftar Akun Pengguna & Akses Login

Seluruh akun menggunakan password default yang sama: `password`.

| No | Peran (Role) | Nama Pengguna | Alamat Email | Cabang Toko | Akses Fitur |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | **Admin Pusat** | Admin Pusat | `admin@example.com` | **Pusat** (Semua) | Memantau stok semua cabang, request transfer, tambah produk/user/cabang. |
| 2 | **Kasir** | Kasir Batam Center | `kasir.batamcenter@example.com` | Cabang Batam Center | Melayani transaksi penjualan & cetak nota khusus di Batam Center. |
| 3 | **Kasir** | Kasir Nagoya | `kasir.nagoya@example.com` | Cabang Nagoya | Melayani transaksi penjualan & cetak nota khusus di Nagoya. |
| 4 | **Kasir** | Kasir Batu Aji | `kasir.batuaji@example.com` | Cabang Batu Aji | Melayani transaksi penjualan & cetak nota khusus di Batu Aji. |

---

## 2. Struktur Data Produk & Stok Awal
* **Produk:** Sudah terisi **39 varian kue lapis asli** dari file Excel (`DAFTAR HARGA NEW.xls`).
* **Stok:** Seluruh stok awal di masing-masing cabang di-inisialisasi ke angka **0** (stok bersih/bersih).
* **Pelanggan:** Tersedia pelanggan default **Pelanggan Umum** untuk mempercepat transaksi kasir POS.

---

## 3. Cara Mengisi Stok Cabang (Alur Kerja Admin Pusat)
Untuk menguji coba transaksi penjualan di kasir, Admin Pusat harus mengisi stok barang terlebih dahulu:
1. Log in sebagai `admin@example.com` (password: `password`).
2. Masuk ke menu **Stok & Logistik -> Stok Barang**.
3. Klik tombol **Edit** pada salah satu produk kue lapis.
4. Pada form edit produk, Anda akan melihat input stok untuk masing-masing cabang (**Cabang Batam Center**, **Cabang Nagoya**, **Cabang Batu Aji**). Isi jumlah stoknya (misalnya `10` atau `15.5` loyang) lalu simpan.
5. Log out, kemudian log in menggunakan salah satu akun kasir di atas (misal `kasir.nagoya@example.com`).
6. Masuk ke halaman **POS** untuk melakukan transaksi dengan stok asli yang baru saja Anda isi!
