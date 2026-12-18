# SRS — Software Requirements Specification
## SEMBAKOPOS v1.0

> Dokumen ini menggambarkan kebutuhan perangkat lunak (Software Requirements Specification) untuk aplikasi Point of Sales & Inventory Management System bernama SEMBAKOPOS.

---

## 1. Pendahuluan

### 1.1 Tujuan Dokumen
Dokumen SRS ini berfungsi sebagai referensi tunggal (single source of truth) untuk seluruh kebutuhan fungsional dan non-fungsional aplikasi SEMBAKOPOS v1.0. Dokumen ini digunakan oleh developer, pemilik proyek, dan stakeholder untuk memastikan pemahaman yang selaras tentang sistem yang akan dibangun.

### 1.2 Cakupan Proyek
SEMBAKOPOS adalah aplikasi Point of Sales berbasis web untuk toko sembako pada satu lokasi. Sistem diinstal pada komputer kasir sebagai server lokal, dan diakses oleh komputer kasir (transaksi) serta laptop owner (dashboard, inventaris, pembelian, laporan) melalui jaringan lokal (LAN).

**Di luar cakupan v1.0:**
- Multi-cabang / multi-tenant
- Microservices
- Offline mode
- Aplikasi mobile native
- Integrasi e-commerce / marketplace

---

## 2. Deskripsi Umum

### 2.1 Perspektif Produk
Aplikasi berjalan di atas Laravel (PHP) dengan database MySQL terpusat di komputer server (kasir). Akses dilakukan melalui browser menggunakan `http://localhost` di komputer kasir dan `http://<ip-server>` di laptop owner.

### 2.2 Fitur Utama
| No | Fitur | Deskripsi Singkat |
|---|---|---|
| 1 | Auth & Authorization | Login, role owner & cashier, middleware & policies |
| 2 | Dashboard | Ringkasan omzet, transaksi, stok menipis, aktivitas terbaru |
| 3 | Point of Sales | Transaksi penjualan, keranjang, pembayaran tunai/non-tunai, struk |
| 4 | Product & Inventory | CRUD produk, kategori, satuan, konversi satuan, histori stok |
| 5 | Purchasing | Pemesanan & penerimaan barang dari supplier, parsial |
| 6 | Supplier | Manajemen data supplier |
| 7 | Financial | Sesi kas, kas masuk/keluar, pengeluaran operasional |
| 8 | Reporting | Laporan penjualan, pembelian, laba kotor, stok, filter tanggal |
| 9 | System Settings | Pengaturan toku, pengguna |
| 10 | Audit & Backup | Audit log, backup & restore database |

### 2.3 User Roles
| Role | Hak Akses Utama |
|---|---|
| **Owner** | Akses penuh: semua modul, manajemen pengguna, backup, pengaturan toko |
| **Cashier** | Akses terbatas: POS, transaksi penjualan, cetak struk, sesi kas, lihat produk |

---

## 3. Kebutuhan Fungsional

### 3.1 Authentication & Authorization
- Pengguna dapat login dengan username dan password.
- Password disimpan dalam bentuk hash (tidak plaintext).
- Role dibatasi menjadi owner dan cashier.
- Akses halaman dikontrol oleh middleware dan policies di sisi server.
- Kasir tidak dapat mengakses halaman owner (laporan keuangan, pengaturan, manajemen pengguna).

### 3.2 Master Data
- Owner dapat menambah, mengedit, mencari, dan menonaktifkan kategori, satuan, produk, dan supplier.
- Setiap produk memiliki satu base unit dan boleh memiliki satuan alternatif dengan konversi.
- SKU dan username harus unik.
- Barcode dapat digunakan untuk pencarian produk.

### 3.3 Inventory
- Stok disimpan dalam base unit.
- Setiap perubahan stok menghasilkan catatan `stock_movements`.
- Stok tidak boleh negatif.
- Stok dapat ditampilkan dalam histori pergerakan.
- Tersedia penyesuaian stok dan stok opname.

### 3.4 Point of Sales (POS)
- Kasir dapat mencari produk dan memasukkannya ke keranjang.
- Kuantitas dapat diubah, diskon dapat diterapkan.
- Subtotal dan total dihitung secara otomatis.
- Pembayaran tunai dengan perhitungan kembalian.
- Pembayaran non-tunai dapat dicatat.
- Transaksi disimpan secara atomik (database transaction).
- Stok berkurang setelah transaksi berhasil.
- Harga jual dan HPP disimpan sebagai snapshot pada saat transaksi.
- Pembayaran gagal tidak mengubah stok.
- Mencegah transaksi ganda (idempotency).
- Struk dapat dicetak.
- Riwayat transaksi tersedia.

### 3.5 Purchasing
- Pembelian harus memiliki supplier.
- Detail pembelian mencakup produk, kuantitas, dan harga beli.
- Penerimaan barang dipisahkan dari pemesanan; stok bertambah hanya saat barang diterima.
- Penerimaan parsial didukung.
- Pembayaran supplier dapat dilakukan secara bertahap.
- Histori harga beli tersimpan.
- Moving weighted average diperbarui saat penerimaan barang.

### 3.6 Financial Management
- Sesi kas: pembuka dan penutup kas dengan saldo awal dan akhir.
- Kas masuk dan kas keluar dapat dicatat.
- Pengeluaran operasional tercatat terpisah dari pembelian persediaan.
- Pembayaran tunai dan non-tunai dipisahkan.
- Rekap dan rekonsiliasi kas tersedia.

### 3.7 Reporting & Analytics
- Dashboard menampilkan omzet hari ini, jumlah transaksi, pembelian hari ini, stok menipis, grafik penjualan, produk terlaris, aktivitas terbaru.
- Laporan penjualan, pembelian, produk terlaris, stok, stok menipis, laba kotor, pengeluaran, hutang supplier.
- Filter tanggal tersedia.
- Export laporan ke Excel atau CSV.

### 3.8 System Settings & Audit
- Pengaturan toko tersedia.
- Audit log mencatat aktivitas penting.
- Backup dan restore database tersedia.

---

## 4. Kebutuhan Non-Fungsional

| Aspek | Kebutuhan |
|---|---|
| **Performansi** | Respons halaman utama < 2 detik dalam jaringan LAN |
| **Keamanan** | Password hash, CSRF, validasi server-side, SQL injection protection, rate limiting login, audit log |
| **Ketersediaan** | Server aktif selama toko beroperasi; tidak menggunakan `php artisan serve` sebagai produksi |
| **Integritas Data** | Database transaction untuk proses kritis, foreign key, tidak ada hapus permanen transaksi |
| **Deployment** | Apache/Nginx di Windows (Laragon), IP statis atau DHCP reservation, firewall dikonfigurasi |
| **Cadangan** | Backup database otomatis dan prosedur restore tersedia |
| **Pengelolaan** | Kredensial tidak disimpan di repository Git (`.env` dikecualikan) |

---

## 5. Constraints & Asumsi

1. Aplikasi versi pertama tidak wajib memiliki offline mode. Jika server mati, client tidak dapat mengakses sistem.
2. Satu database terpusat di komputer kasir.
3. Target pengguna: Owner dan Cashier saja.
4. Laravel dan PHP harus versi yang didukung secara resmi dan kompatibel.
5. Frontend menggunakan Blade dan Livewire; tidak menambahkan React/Vue tanpa kebutuhan jelas.
6. Tidak ada dummy data sebagai pengganti implementasi produksi.

---

## 6. Keputusan yang Membutuhkan Konfirmasi

Berikut adalah daftar keputusan yang masih membutuhkan klarifikasi dari pemilik proyek sebelum implementasi Phase 1 dimulai:

| No | Keputusan | Pilihan | Status |
|---|---|---|---|
| 1 | Web server produksi di LAN | Apache | ✓ Disetujui |
| 2 | IP server | DHCP | ✓ Disetujui |
| 3 | Password database produksi | Kosong | ✓ Disetujui |
| 4 | Frontend interaktif | Livewire + Alpine.js | ✓ Disetujui |
| 5 | Cetak struk | Printer thermal via browser | ✓ Disetujui |
| 6 | Backup database | Otomatis | ✓ Disetujui |
| 7 | Repository Git | Repo milik pemilik proyek | ✓ Disetujui |

---

## 7. Referensi
- [`docs/BUSINESS_PROCESS.md`](BUSINESS_PROCESS.md)
- [`docs/DATABASE_DESIGN.md`](DATABASE_DESIGN.md)
- [`docs/ERD.md`](ERD.md)
- Blueprint Implementasi SEMBAKOPOS v1.0

---