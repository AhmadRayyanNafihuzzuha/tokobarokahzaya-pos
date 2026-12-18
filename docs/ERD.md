# ERD — Entity Relationship Diagram
## SEMBAKOPOS v1.0

> Dokumen ini menggambarkan hubungan antar entitas dalam database SEMBAKOPOS. Karena berbasis teks, diagram dirujuk menggunakan sintaks Mermaid yang dapat dirender di editor yang mendukung Mermaid (seperti VS Code dengan extensi Mermaid, GitHub, dll.).

---

## 1. Mermaid ERD

```mermaid
erDiagram
    roles ||--o{ users : "has"
    users ||--o{ sales : "kasir"
    users ||--o{ purchases : "membuat"
    users ||--o{ cash_sessions : "buka"
    users ||--o{ cash_transactions : "buat"
    users ||--o{ expenses : "buat"
    users ||--o{ stock_movements : "catat"
    users ||--o{ stock_opnames : "lakukan"

    categories ||--o{ products : "mengelompokkan"
    units ||--o{ products : "base unit"
    units ||--o{ product_units : "digunakan dalam"
    units ||--o{ sale_items : "satuan transaksi"
    units ||--o{ purchase_items : "satuan pembelian"

    products ||--o{ product_units : "memiliki"
    products ||--o{ sale_items : "terjual dalam"
    products ||--o{ purchase_items : "dibeli dalam"
    products ||--o{ stock_movements : "pergerakan"
    products ||--o{ stock_opname_items : "dicek dalam opname"

    suppliers ||--o{ purchases : "menyediakan"

    cash_sessions ||--o{ sales : "transaksi dalam"
    cash_sessions ||--o{ cash_transactions : "catatan kas"

    sales ||--o{ sale_items : "memiliki"
    sales ||--o{ sale_payments : "pembayaran"

    purchases ||--o{ purchase_items : "memiliki"
    purchases ||--o{ purchase_receipts : "terima barang"
    purchases ||--o{ purchase_payments : "pembayaran"

    purchase_receipts ||--o{ purchase_receipt_items : "detail terima"

    stock_opnames ||--o{ stock_opname_items : "item opname"
```

---

## 2. Deskripsi Entitas

### Master Data
| Entitas | Deskripsi |
|---|---|
| **roles** | Role pengguna: owner, cashier |
| **users** | Data pengguna sistem (kasir dan owner) |
| **categories** | Kategori produk (contoh: Beras, Minyak, Gula) |
| **units** | Satuan ukuran (contoh: Pcs, Karton, Dus) |
| **products** | Master produk dengan SKU, barcode, harga beli/jual, stok |
| **product_units** | Konversi satuan produk ke base unit |
| **suppliers** | Data supplier barang |

### Transaksi Penjualan
| Entitas | Deskripsi |
|---|---|
| **sales** | Header transaksi penjualan (invoice, total, tanggal) |
| **sale_items** | Detail item penjualan dengan snapshot harga dan HPP |
| **sale_payments** | Pembayaran penjualan (tunai / non-tunai) |

### Transaksi Pembelian
| Entitas | Deskripsi |
|---|---|
| **purchases** | Header pemesanan pembelian ke supplier |
| **purchase_items** | Detail item yang dibeli |
| **purchase_receipts** | Penerimaan barang fisik dari supplier |
| **purchase_receipt_items** | Detail jumlah barang yang diterima per receipt |
| **purchase_payments** | Pembayaran kepada supplier (bertahap) |

### Inventaris
| Entitas | Deskripsi |
|---|---|
| **stock_movements** | Buku besar pergerakan stok (ledger) |
| **stock_opnames** | Penyelenggaraan stok opname |
| **stock_opname_items** | Hitungan fisik per produk dalam opname |

### Keuangan
| Entitas | Deskripsi |
|---|---|
| **cash_sessions** | Sesi buka/tutup kas |
| **cash_transactions** | Catatan kas masuk/keluar per sesi |
| **expenses** | Pengeluaran operasional toko |

---

## 3. Kardinalitas & Aturan Relasi

| Relasi | Kardinalitas | Aturan |
|---|---|---|
| roles → users | 1 : N | Setiap user memiliki satu role |
| users → sales | 1 : N | Kasir dapat membuat banyak penjualan |
| users → purchases | 1 : N | User dapat membuat banyak pembelian |
| users → cash_sessions | 1 : N | User dapat buka banyak sesi kas (berurutan) |
| categories → products | 1 : N | Produk memiliki satu kategori |
| units → products | 1 : N | Produk memiliki satu base unit |
| products → sale_items | 1 : N | Produk dapat muncul dalam banyak sale item |
| products → stock_movements | 1 : N | Setiap perubahan stok dicatat |
| sales → sale_items | 1 : N | Penjualan memiliki satu atau lebih item |
| purchases → purchase_receipts | 1 : N | Pembelian dapat diterima dalam beberapa kali |
| cash_sessions → sales | 1 : N | Sesi kas terkait banyak penjualan |
| cash_sessions → cash_transactions | 1 : N | Sesi kas terkait banyak catatan kas |

---

## 4. Catatan Implementasi

- Semua relasi menggunakan `BIGINT UNSIGNED` foreign key.
- `ON DELETE RESTRICT` disarankan untuk mencegah hapus data master yang masih memiliki referensi transaksi.
- Tabel transaksi (`sales`, `purchases`) sebaiknya menggunakan soft delete atau status `cancelled`, bukan hapus permanen.
- Indeks ditambahkan pada semua foreign key dan kolom yang sering digunakan dalam `WHERE` / `JOIN` / `ORDER BY`.

---