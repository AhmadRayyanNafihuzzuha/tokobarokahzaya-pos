# DATABASE_DESIGN — Desain Database
## SEMBAKOPOS v1.0

> Dokumen ini mencakup desain database MySQL untuk SEMBAKOPOS v1.0, termasuk definisi tabel, relasi, indeks, dan aturan integritas.

---

## 1. Spesifikasi Umum

| Item | Nilai |
|---|---|
| Database Engine | MySQL 8.4.3 (InnoDB) |
| Charset | `utf8mb4` |
| Collation | `utf8mb4_unicode_ci` |
| Primary Key | `BIGINT UNSIGNED`, auto-increment |
| Nilai Uang | `DECIMAL(15,2)` |
| Kuantitas | `DECIMAL(15,3)` |
| Waktu Transaksi | `TIMESTAMP` |
| Unique Constraint | SKU, username, nomor transaksi (invoice) |

**Aturan:**
- Jangan menggunakan `FLOAT` atau `DOUBLE` untuk perhitungan uang.
- Setiap tabel memiliki `created_at` dan `updated_at` (kecuali tabel pivot/tabel historis yang disebutkan).
- Foreign key digunakan untuk relasi.
- Index pada kolom pencarian dan foreign key.

---

## 2. Master Data Tables

### 2.1 `roles`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| name | VARCHAR(50) | NO | Unique |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 2.2 `users`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| role_id | BIGINT UNSIGNED | NO | FK → roles.id |
| name | VARCHAR(100) | NO | |
| username | VARCHAR(50) | NO | Unique |
| password | VARCHAR(255) | NO | Hashed |
| is_active | TINYINT(1) | NO | Default 1 |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 2.3 `categories`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| name | VARCHAR(100) | NO | |
| description | TEXT | YES | |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 2.4 `units`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| name | VARCHAR(50) | NO | Contoh: "Karton", "Pcs" |
| symbol | VARCHAR(10) | NO | Contoh: "ktn", "pcs" |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 2.5 `products`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| category_id | BIGINT UNSIGNED | NO | FK → categories.id |
| base_unit_id | BIGINT UNSIGNED | NO | FK → units.id |
| sku | VARCHAR(50) | NO | Unique |
| barcode | VARCHAR(100) | YES | Unique (nullable) |
| name | VARCHAR(150) | NO | |
| description | TEXT | YES | |
| cost_price | DECIMAL(15,2) | NO | Harga beli |
| selling_price | DECIMAL(15,2) | NO | Harga jual |
| stock | DECIMAL(15,3) | NO | Default 0 (base unit) |
| minimum_stock | DECIMAL(15,3) | NO | Default 0 |
| is_active | TINYINT(1) | NO | Default 1 |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 2.6 `product_units`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| product_id | BIGINT UNSIGNED | NO | FK → products.id |
| unit_id | BIGINT UNSIGNED | NO | FK → units.id |
| conversion_factor | DECIMAL(15,3) | NO | Faktor konversi ke base unit |
| is_base_unit | TINYINT(1) | NO | Default 0 |
| created_at | TIMESTAMP | YES | |

### 2.7 `suppliers`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| name | VARCHAR(150) | NO | |
| phone | VARCHAR(30) | YES | |
| address | TEXT | YES | |
| notes | TEXT | YES | |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

---

## 3. Sales Tables

### 3.1 `sales`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| invoice_number | VARCHAR(50) | NO | Unique |
| cashier_id | BIGINT UNSIGNED | NO | FK → users.id |
| cash_session_id | BIGINT UNSIGNED | NO | FK → cash_sessions.id |
| transaction_date | TIMESTAMP | NO | |
| subtotal | DECIMAL(15,2) | NO | |
| discount | DECIMAL(15,2) | NO | Default 0 |
| total | DECIMAL(15,2) | NO | |
| payment_status | VARCHAR(20) | NO | pending / paid / partial |
| status | VARCHAR(20) | NO | draft / completed / cancelled |
| notes | TEXT | YES | |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 3.2 `sale_items`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| sale_id | BIGINT UNSIGNED | NO | FK → sales.id |
| product_id | BIGINT UNSIGNED | NO | FK → products.id |
| product_name_snapshot | VARCHAR(150) | NO | |
| sku_snapshot | VARCHAR(50) | NO | |
| unit_id | BIGINT UNSIGNED | NO | FK → units.id |
| quantity | DECIMAL(15,3) | NO | Kuantitas dalam unit transaksi |
| conversion_factor_snapshot | DECIMAL(15,3) | NO | |
| base_quantity | DECIMAL(15,3) | NO | quantity × conversion_factor |
| selling_price | DECIMAL(15,2) | NO | Snapshot |
| cost_price_snapshot | DECIMAL(15,2) | NO | HPP snapshot |
| discount | DECIMAL(15,2) | NO | Default 0 |
| subtotal | DECIMAL(15,2) | NO | |
| created_at | TIMESTAMP | YES | |

### 3.3 `sale_payments`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| sale_id | BIGINT UNSIGNED | NO | FK → sales.id |
| payment_method | VARCHAR(20) | NO | cash / non_cash |
| amount | DECIMAL(15,2) | NO | |
| reference_number | VARCHAR(100) | YES | |
| paid_at | TIMESTAMP | NO | |

---

## 4. Purchase Tables

### 4.1 `purchases`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| invoice_number | VARCHAR(50) | NO | Unique |
| supplier_id | BIGINT UNSIGNED | NO | FK → suppliers.id |
| user_id | BIGINT UNSIGNED | NO | FK → users.id |
| purchase_date | TIMESTAMP | NO | |
| subtotal | DECIMAL(15,2) | NO | |
| additional_cost | DECIMAL(15,2) | NO | Default 0 |
| discount | DECIMAL(15,2) | NO | Default 0 |
| total | DECIMAL(15,2) | NO | |
| payment_status | VARCHAR(20) | NO | pending / paid / partial |
| status | VARCHAR(20) | NO | ordered / received / cancelled |
| notes | TEXT | YES | |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 4.2 `purchase_items`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| purchase_id | BIGINT UNSIGNED | NO | FK → purchases.id |
| product_id | BIGINT UNSIGNED | NO | FK → products.id |
| unit_id | BIGINT UNSIGNED | NO | FK → units.id |
| quantity | DECIMAL(15,3) | NO | |
| conversion_factor_snapshot | DECIMAL(15,3) | NO | |
| base_quantity | DECIMAL(15,3) | NO | |
| purchase_price | DECIMAL(15,2) | NO | |
| subtotal | DECIMAL(15,2) | NO | |

### 4.3 `purchase_receipts`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| purchase_id | BIGINT UNSIGNED | NO | FK → purchases.id |
| receipt_number | VARCHAR(50) | NO | Unique |
| received_by | BIGINT UNSIGNED | NO | FK → users.id |
| received_at | TIMESTAMP | NO | |
| status | VARCHAR(20) | NO | partial / completed |
| notes | TEXT | YES | |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 4.4 `purchase_receipt_items`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| purchase_receipt_id | BIGINT UNSIGNED | NO | FK → purchase_receipts.id |
| purchase_item_id | BIGINT UNSIGNED | NO | FK → purchase_items.id |
| quantity_received | DECIMAL(15,3) | NO | |
| created_at | TIMESTAMP | YES | |

### 4.5 `purchase_payments`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| purchase_id | BIGINT UNSIGNED | NO | FK → purchases.id |
| amount | DECIMAL(15,2) | NO | |
| payment_method | VARCHAR(20) | NO | |
| payment_date | TIMESTAMP | NO | |
| reference_number | VARCHAR(100) | YES | |

---

## 5. Inventory Tables

### 5.1 `stock_movements`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| product_id | BIGINT UNSIGNED | NO | FK → products.id |
| movement_type | VARCHAR(20) | NO | in / out / adjustment / opname / return_in / return_out |
| reference_type | VARCHAR(50) | NO | sale / purchase_receipt / adjustment / opname |
| reference_id | BIGINT UNSIGNED | NO | ID dari referensi |
| quantity_in | DECIMAL(15,3) | NO | Default 0 |
| quantity_out | DECIMAL(15,3) | NO | Default 0 |
| balance_after | DECIMAL(15,3) | NO | |
| unit_cost | DECIMAL(15,2) | YES | |
| notes | TEXT | YES | |
| user_id | BIGINT UNSIGNED | NO | FK → users.id |
| created_at | TIMESTAMP | YES | |

### 5.2 `stock_opnames`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| opname_number | VARCHAR(50) | NO | Unique |
| user_id | BIGINT UNSIGNED | NO | FK → users.id |
| opname_date | TIMESTAMP | NO | |
| status | VARCHAR(20) | NO | draft / completed |
| notes | TEXT | YES | |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

### 5.3 `stock_opname_items`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| stock_opname_id | BIGINT UNSIGNED | NO | FK → stock_opnames.id |
| product_id | BIGINT UNSIGNED | NO | FK → products.id |
| system_stock | DECIMAL(15,3) | NO | |
| physical_stock | DECIMAL(15,3) | NO | |
| difference | DECIMAL(15,3) | NO | |

---

## 6. Financial Tables

### 6.1 `cash_sessions`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| user_id | BIGINT UNSIGNED | NO | FK → users.id |
| opening_balance | DECIMAL(15,2) | NO | |
| closing_balance | DECIMAL(15,2) | YES | |
| expected_balance | DECIMAL(15,2) | YES | |
| difference | DECIMAL(15,2) | YES | |
| opened_at | TIMESTAMP | NO | |
| closed_at | TIMESTAMP | YES | |
| status | VARCHAR(20) | NO | open / closed |

### 6.2 `cash_transactions`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| cash_session_id | BIGINT UNSIGNED | NO | FK → cash_sessions.id |
| transaction_type | VARCHAR(20) | NO | income / expense |
| reference_type | VARCHAR(50) | NO | sale / expense / adjustment |
| reference_id | BIGINT UNSIGNED | NO | |
| amount | DECIMAL(15,2) | NO | |
| description | VARCHAR(255) | YES | |
| created_by | BIGINT UNSIGNED | NO | FK → users.id |
| created_at | TIMESTAMP | YES | |

### 6.3 `expenses`
| Kolom | Tipe | Null | Keterangan |
|---|---|---|---|
| id | BIGINT UNSIGNED | NO | PK |
| expense_number | VARCHAR(50) | NO | Unique |
| category | VARCHAR(100) | NO | |
| description | VARCHAR(255) | NO | |
| amount | DECIMAL(15,2) | NO | |
| expense_date | TIMESTAMP | NO | |
| user_id | BIGINT UNSIGNED | NO | FK → users.id |
| created_at | TIMESTAMP | YES | |
| updated_at | TIMESTAMP | YES | |

---

## 7. Additional Tables (Implementasi Bertahap)

| Tabel | Keterangan |
|---|---|
| `sales_returns` | Retur penjualan |
| `sales_return_items` | Item retur penjualan |
| `purchase_returns` | Retur pembelian |
| `purchase_return_items` | Item retur pembelian |
| `audit_logs` | Log aktivitas sistem |
| `product_price_histories` | Histori perubahan harga beli/jual |
| `expense_categories` | Kategori pengeluaran |
| `store_settings` | Pengaturan toko |

---

## 8. Relasi Utama (ERD Teks)

```
roles 1:N users
users 1:N sales (cashier)
users 1:N purchases
users 1:N cash_sessions
users 1:N cash_transactions
users 1:N expenses
users 1:N stock_movements
users 1:N stock_opnames

categories 1:N products
units 1:N products (base_unit)
units 1:N product_units
units 1:N sale_items
units 1:N purchase_items

products 1:N product_units
products 1:N sale_items
products 1:N purchase_items
products 1:N stock_movements
products 1:N stock_opname_items

suppliers 1:N purchases

cash_sessions 1:N sales (cash_session)
cash_sessions 1:N cash_transactions

sales 1:N sale_items
sales 1:N sale_payments

purchases 1:N purchase_items
purchases 1:N purchase_receipts
purchases 1:N purchase_payments

purchase_receipts 1:N purchase_receipt_items

stock_opnames 1:N stock_opname_items
```

---

## 9. Indeks yang Disarankan

| Tabel | Kolom | Tipe Indeks | Alasan |
|---|---|---|---|
| products | sku | Unique | Cegah duplikasi SKU |
| products | barcode | Unique | Cegah duplikasi barcode |
| sales | invoice_number | Unique | Nomor transaksi unik |
| sales | cashier_id | Index | Query penjualan per kasir |
| sales | transaction_date | Index | Laporan per tanggal |
| sale_items | sale_id | Index | Join ke sales |
| sale_items | product_id | Index | Query item per produk |
| purchases | invoice_number | Unique | Nomor transaksi unik |
| purchases | supplier_id | Index | Query pembelian per supplier |
| purchases | purchase_date | Index | Laporan pembelian |
| purchase_items | purchase_id | Index | Join ke purchases |
| purchase_items | product_id | Index | Query item pembelian |
| stock_movements | product_id | Index | Histori stok per produk |
| stock_movements | created_at | Index | Laporan pergerakan stok |
| stock_movements | reference_type | Index | Filter berdasarkan sumber |
| stock_movements | reference_id | Index | Join ke referensi |
| cash_sessions | user_id | Index | Sesi kas per pengguna |
| cash_sessions | status | Index | Filter sesi terbuka/tertutup |
| cash_transactions | cash_session_id | Index | Transaksi per sesi |
| expenses | expense_date | Index | Laporan pengeluaran |
| users | username | Unique | Login |
| users | role_id | Index | Filter per role |

---

## 10. Aturan Integritas

1. Stok produk tidak boleh negatif (dicek di aplikasi level).
2. Setiap `sale_item` harus memiliki `product_id` yang valid dan aktif.
3. Setiap `purchase_item` harus terkait dengan `purchase` yang memiliki supplier.
4. `stock_movements.balance_after` harus konsisten dengan perhitungan stok.
5. `cash_sessions.closing_balance` hanya dapat diisi saat status `closed`.
6. Tabel transaksi (`sales`, `purchases`) tidak boleh dihapus permanen; gunakan soft delete atau status `cancelled`.

---