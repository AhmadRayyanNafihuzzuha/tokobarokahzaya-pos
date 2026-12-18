# BUSINESS_PROCESS — Dokumen Proses Bisnis
## SEMBAKOPOS v1.0

> Dokumen ini menggambarkan alur proses bisnis utama dalam SEMBAKOPOS, termasuk penjualan, pembelian, inventaris, dan keuangan.

---

## 1. Proses Penjualan (Point of Sales)

### Alur Singkat
1. Kasir membuka sesi kas (cash session) dengan saldo awal.
2. Kasir membuka halaman POS.
3. Kasir mencari produk atau memindai barcode.
4. Produk ditambahkan ke keranjang dengan kuantitas.
5. Sistem menampilkan subtotal, diskon, dan total.
6. Kasir memilih metode pembayaran (tunai / non-tunai).
7. Jika tunai, kasir memasukkan jumlah uang diterima; sistem menghitung kembalian.
8. Kasir menekan tombol bayar.
9. Sistem memvalidasi stok mencukupi.
10. Sistem menyimpan transaksi dalam satu database transaction:
   - Tabel `sales`
   - Tabel `sale_items` (dengan snapshot harga dan HPP)
   - Tabel `sale_payments`
   - Pengurangan stok via `InventoryService`
   - Catatan `stock_movements`
11. Sistem mencetak struk.
12. Transaksi muncul di riwayat penjualan.

### Aturan Bisnis Penjualan
- Setiap penjualan memiliki invoice unik.
- Harga jual dan HPP disimpan sebagai snapshot saat transaksi.
- Stok diperiksa sebelum pembayaran diproses.
- Stok dikurangi hanya setelah transaksi berhasil.
- Pembayaran gagal tidak mengubah stok.
- Mencegah transaksi ganda (idempotency key).
- Transaksi selesai tidak boleh dihapus permanen.
- Semua proses stok dan transaksi dalam satu database transaction.

### Activity Diagram (Teks)
```
[Mulai] → [Buka Sesi Kas] → [Buka Halaman POS]
   ↓
[Cari / Scan Produk] → [Tambah ke Keranjang] → [Ubah Kuantitas / Diskon]
   ↓
[Tampilkan Total] → [Pilih Metode Pembayaran]
   ↓
[Validasi Stok] → [Stok Cukup?] ──No──→ [Tolak Transaksi / Tampilkan Peringatan] → [Kembali ke Keranjang]
   ↓ Ya
[Proses Pembayaran] → [Pembayaran Berhasil?] ──No──→ [Batalkan / Kembali ke Pembayaran]
   ↓ Ya
[Database Transaction: Simpan Sale, Items, Payment, Kurangi Stok, Buat Stock Movement]
   ↓
[Cetak Struk] → [Simpan ke Riwayat] → [Selesai]
```

---

## 2. Proses Pembelian

### Alur Singkat
1. Owner memilih supplier.
2. Owner membuat pemesanan pembelian dengan detail produk, kuantitas, dan harga beli.
3. Barang dikirim oleh supplier.
4. Owner melakukan penerimaan barang (purchase receipt).
5. Jika penerimaan parsial, hanya jumlah yang diterima yang dicatat.
6. Saat barang diterima, stok bertambah dan moving weighted average diperbarui.
7. Owner mencatat pembayaran kepada supplier (bisa bertahap).
8. Status hutang supplier diperbarui.

### Aturan Bisnis Pembelian
- Pembelian harus memiliki supplier.
- Penerimaan barang dipisahkan dari pemesanan.
- Stok bertambah hanya saat barang benar-benar diterima.
- Penerimaan parsial didukung.
- Histori harga beli tersimpan.
- Pembatalan pembelian yang sudah diterima menggunakan proses pembalik stok (stock movement out).

### Activity Diagram (Teks)
```
[Mulai] → [Pilih Supplier] → [Buat Pemesanan Pembelian]
   ↓
[Detail Produk & Harga Beli] → [Simpan Pembelian (status: menunggu penerimaan)]
   ↓
[Barang Diterima] → [Buat Purchase Receipt] → [Parsial?]
   ↓ Ya
[Terima Jumlah Parsial] → [Stok Bertambah Sejumlah Diterima] → [Sisa Masih Menunggu]
   ↓ Tidak
[Terima Semua] → [Stok Bertambah] → [Update Moving Weighted Average]
   ↓
[Catat Pembayaran Supplier] → [Update Status Hutang] → [Selesai]
```

---

## 3. Proses Manajemen Inventaris

### Alur Perubahan Stok
Setiap perubahan stok harus melalui `InventoryService` dan menghasilkan catatan di `stock_movements`:

| Tipe Pergerakan | Sumber | Arah Stok |
|---|---|---|
| `in` | Pembelian diterima | Bertambah |
| `out` | Penjualan | Berkurang |
| `adjustment` | Penyesuaian stok owner | Bertambah / Berkurang |
| `opname` | Stok opname | Bertambah / Berkurang |
| `return_in` | Retur pembelian | Berkurang |
| `return_out` | Retur penjualan (layak jual) | Bertambah |

### Rumus Stok
```text
Stok Akhir = Stok Awal + Stok Masuk - Stok Keluar
```

### Aturan
- Stok disimpan dalam base unit.
- Konversi satuan disimpan sebagai snapshot pada transaksi.
- Stok tidak boleh negatif.
- Setiap perubahan stok dapat ditelusori berdasarkan pengguna dan sumber transaksi.

---

## 4. Proses Manajemen Kas (Cash Session)

### Alur
1. Kasir membuka sesi kas dengan saldo awal (opening balance).
2. Selama sesi aktif, semua transaksi penjualan tunai menambah saldo kas.
3. Pengeluaran kas (expenses) mengurangi saldo kas.
4. Kasir menutup sesi kas dengan mencatat saldo akhir (closing balance).
5. Sistem menghitung expected balance dan selisih (difference).
6. Owner meninjau rekap kas dan rekonsiliasi.

### Aturan
- Setiap sesi kas memiliki saldo awal dan akhir.
- Pembayaran tunai dan non-tunai dipisahkan.
- Saldo kas yang diharapkan dihitung berdasarkan transaksi yang memengaruhi kas.
- Pembelian persediaan tidak otomatis dianggap biaya operasional.

---

## 5. Proses Keuangan & Laporan

### Komponen Keuangan
- **Omzet**: Total penjualan yang sudah lunas.
- **HPP**: Biaya pokok terjual dari snapshot HPP pada setiap sale item.
- **Laba Kotor**: Omzet - HPP.
- **Biaya Operasional**: Pengeluaran toko (sewa, listrik, gaji, dll.).
- **Laba Bersih**: Laba Kotor - Biaya Operasional.

### Laporan yang Tersedia
- Laporan penjualan per tanggal.
- Laporan pembelian per tanggal.
- Laporan produk terlaris.
- Laporan stok dan stok menipis.
- Laporan laba kotor.
- Laporan pengeluaran operasional.
- Laporan hutang supplier.

Semua laporan mendukung filter tanggal dan export ke Excel/CSV.

---

## 6. Keamanan & Audit

- Semua transaksi finansial dapat diaudit (audit log).
- Role-based access control melalui Policies dan Middleware.
- Transaksi tidak dapat dihapus permanen.
- Database transaction digunakan untuk proses bisnis kritis.

---