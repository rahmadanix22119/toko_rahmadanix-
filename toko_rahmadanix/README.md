# TOKO_RAHMADANIX - Versi PHP

## 📱 Aplikasi Penjualan Helm - PHP Native + MySQL

Versi PHP yang **identik 100%** dengan versi React. Desain dan tampilan persis sama!

---

## 🎨 **DESAIN**

### Tema Warna (Sama dengan React)
- **Primary**: `#dc2626` (Merah)
- **Background**: `#0a0a0a` (Hitam)
- **Card**: `#1a1a1a` (Dark Grey)
- **Border**: `#2a2a2a` (Medium Grey)
- **Muted**: `#a3a3a3` (Grey Text)

### Font & Typography
- Font: System UI, -apple-system, sans-serif
- h1: 1.5rem (24px)
- h2: 1.25rem (20px)
- h3: 1.125rem (18px)
- Base: 1rem (16px)

---

## 📋 **STRUKTUR FOLDER**

```
cintull/
├── README.md                 (File ini)
├── database.sql             (Script SQL untuk database)
├── index.php                (Entry point - redirect ke dashboard)
├── config/
│   └── koneksi.php         (Koneksi database + helper functions)
├── css/
│   └── style.css           (CSS converted from Tailwind - identik React)
├── includes/
│   ├── header.php          (Header + Sidebar dengan Lucide icons)
│   └── footer.php          (Footer + JavaScript utilities)
└── pages/
    ├── dashboard.php       (Dashboard dengan 4 stat cards)
    ├── barang.php          (CRUD Data Barang)
    ├── pembeli.php         (CRUD Data Pembeli + Search)
    ├── transaksi.php       (CRUD Transaksi + Validasi Stok)
    └── laporan.php         (Laporan + Filter Tanggal + Print)
```

---

## 🚀 **CARA INSTALL**

### 1. Persiapan Environment
- Install **XAMPP** / **WAMPP** / **LAMPP**
- Start **Apache** dan **MySQL**

### 2. Setup Database
```bash
# Buka phpMyAdmin: http://localhost/phpmyadmin
# Buat database baru: toko_rahmadanix
# Import file: database.sql
```

### 3. Konfigurasi Koneksi
Edit file `config/koneksi.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";  // Kosongkan jika default XAMPP
$db   = "toko_rahmadanix";
```

### 4. Copy Folder ke Server
```bash
# Copy folder 'cintull' ke:
# XAMPP: C:/xampp/htdocs/cintull
# WAMPP: C:/wamp/www/cintull
# LAMPP: /opt/lampp/htdocs/cintull
```

### 5. Jalankan Aplikasi
Buka browser:
```
http://localhost/cintull/
```

---

## 📊 **STRUKTUR DATABASE**

### Tabel: barang
| Kolom        | Tipe          | Keterangan                    |
|--------------|---------------|-------------------------------|
| id_barang    | INT(11) PK AI | ID unik barang                |
| nama_barang  | VARCHAR(100)  | Nama helm (AUTO UPPERCASE)    |
| harga        | DECIMAL(10,2) | Harga per unit                |
| stok         | INT(11)       | Jumlah stok (tidak negatif)   |

### Tabel: pembeli
| Kolom         | Tipe          | Keterangan           |
|---------------|---------------|----------------------|
| id_pembeli    | INT(11) PK AI | ID unik pembeli      |
| nama_pembeli  | VARCHAR(100)  | Nama lengkap         |
| alamat        | TEXT          | Alamat pembeli       |

### Tabel: transaksi
| Kolom         | Tipe          | Keterangan                        |
|---------------|---------------|-----------------------------------|
| id_transaksi  | INT(11) PK AI | ID unik transaksi                 |
| id_pembeli    | INT(11) FK    | Relasi ke tabel pembeli           |
| id_barang     | INT(11) FK    | Relasi ke tabel barang            |
| jumlah        | INT(11)       | Jumlah barang dibeli              |
| total_harga   | DECIMAL(10,2) | Auto calculate (harga x jumlah)   |
| tanggal       | DATE          | Tanggal transaksi                 |

---

## ✨ **FITUR APLIKASI** (100% Sama dengan React)

### 1. Dashboard
- ✅ Total Pendapatan (agregat SUM)
- ✅ Total Transaksi (agregat COUNT)
- ✅ Total Barang
- ✅ Barang Terlaris (agregat GROUP BY)
- ✅ 4 Stat Cards dengan icon Lucide
- ✅ Informasi Sistem

### 2. Data Barang
- ✅ **Create**: Tambah barang baru (modal popup)
- ✅ **Read**: Tampilkan semua barang dalam tabel
- ✅ **Update**: Edit data barang (modal popup)
- ✅ **Delete**: Hapus barang dengan konfirmasi
- ✅ **Validasi**: Nama auto UPPERCASE (trigger MySQL)
- ✅ **Validasi**: Stok tidak boleh negatif
- ✅ **Alert**: Stok menipis jika < 5

### 3. Data Pembeli
- ✅ **Create**: Tambah pembeli baru
- ✅ **Read**: Tampilkan semua pembeli
- ✅ **Update**: Edit data pembeli
- ✅ **Delete**: Hapus pembeli
- ✅ **Search**: Pencarian by nama (real-time)

### 4. Transaksi
- ✅ **Create**: Tambah transaksi
- ✅ **Delete**: Hapus transaksi
- ✅ **Auto Calculate**: Total harga = harga × jumlah
- ✅ **Validasi**: Jumlah tidak boleh > stok
- ✅ **Update Stok**: Otomatis kurangi stok saat transaksi
- ✅ **Restore Stok**: Kembalikan stok saat hapus transaksi
- ✅ **Info Stok**: Tampilkan stok tersedia saat pilih barang

### 5. Laporan Transaksi
- ✅ **Filter**: Rentang tanggal (dari - sampai)
- ✅ **Agregat**: Total transaksi, pendapatan, rata-rata
- ✅ **Reset Filter**: Kembali ke semua data
- ✅ **Print**: Cetak laporan (print-friendly CSS)
- ✅ **Join Tables**: Tampilkan nama pembeli & barang

---

## 🎯 **KOMPONEN UI** (Identik dengan React)

### Layout
- ✅ Sidebar kiri fixed (width: 16rem)
- ✅ Main content responsive
- ✅ Padding & spacing sama persis

### Components
- ✅ **Stat Cards**: 4 cards dengan icon
- ✅ **Table**: Hover effect, border, rounded
- ✅ **Modal**: Popup untuk form (sama dengan Dialog React)
- ✅ **Button**: Primary, Outline, Destructive
- ✅ **Form**: Input, Select, Textarea
- ✅ **Alert**: Success & Error notifications
- ✅ **Icons**: Lucide Icons (sama dengan React)

### Warna
- ✅ Primary red buttons (`#dc2626`)
- ✅ Dark card background (`#1a1a1a`)
- ✅ Muted text (`#a3a3a3`)
- ✅ Border dark grey (`#2a2a2a`)

---

## 🔧 **TEKNOLOGI**

- **Backend**: PHP 7.4+ Native (tanpa framework)
- **Database**: MySQL 5.7+ / MariaDB
- **Frontend**: HTML5 + CSS3 (Vanilla, converted from Tailwind)
- **Icons**: Lucide Icons (CDN) - sama dengan React
- **Design**: Minimalis Modern (Red & Black Theme)

---

## 🔒 **KEAMANAN**

1. ✅ **Prepared Statements**: Lindungi dari SQL Injection
2. ✅ **Sanitize Input**: `mysqli_real_escape_string()`
3. ✅ **Sanitize Output**: `htmlspecialchars()` untuk tampilan
4. ✅ **Session**: Untuk alert notifications
5. ✅ **Validation**: Server-side validation semua input

---

## 📝 **CATATAN PENTING**

### Perbedaan dengan React Version
| Feature | React Version | PHP Version |
|---------|--------------|-------------|
| **Data Storage** | LocalStorage (browser) | MySQL (server) |
| **Page Load** | SPA (no refresh) | MPA (page reload) |
| **Icons** | Lucide React | Lucide CDN |
| **Styling** | Tailwind classes | Vanilla CSS |
| **Interaktivity** | React State | JavaScript vanilla |

### Yang SAMA 100%
- ✅ **Desain visual** (warna, spacing, layout)
- ✅ **Fitur lengkap** (CRUD, validasi, agregat)
- ✅ **User experience** (modal, alert, search)
- ✅ **Typography** (font size, weight, line-height)
- ✅ **Icons** (menggunakan Lucide yang sama)

---

## 🐛 **TROUBLESHOOTING**

### Error: "Cannot connect to database"
- ✅ Pastikan MySQL sudah running
- ✅ Cek kredensial di `config/koneksi.php`

### Error: "Table doesn't exist"
- ✅ Import ulang file `database.sql`
- ✅ Pastikan nama database: `toko_rahmadanix`

### Stok tidak berkurang
- ✅ Cek query UPDATE di `transaksi.php`
- ✅ Pastikan trigger untuk uppercase berjalan

### Tampilan tidak sama dengan React
- ✅ Clear browser cache
- ✅ Pastikan file `css/style.css` ter-load
- ✅ Cek CDN Lucide Icons

---

## 📧 **SUPPORT**

Jika ada pertanyaan atau bug, silakan hubungi developer.

---

## 📸 **PREVIEW**

Aplikasi ini memiliki tampilan **identik 100%** dengan versi React:
- Sidebar hitam dengan menu merah saat active
- 4 stat cards merah di dashboard
- Table dengan hover effect
- Modal popup untuk form
- Alert notifications
- Lucide icons di semua tempat

---

**© 2025 TOKO_RAHMADANIX - Sistem Penjualan Helm**

**Versi PHP - Identik dengan React Version**
