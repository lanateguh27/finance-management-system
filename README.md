# Finance Management System

Aplikasi manajemen keuangan berbasis web yang dikembangkan menggunakan Laravel 12 untuk membantu pencatatan, pengelolaan, dan pemantauan transaksi keuangan secara terstruktur.

## Fitur Utama

- **Authentication:** Login dan logout dengan validasi keamanan.
- **Role-Based Access Control:** Pembatasan akses berdasarkan peran pengguna.
- **Dashboard:** Menampilkan total pemasukan, pengeluaran, saldo, grafik keuangan, dan transaksi terbaru.
- **Category Management:** Pengelolaan kategori pemasukan dan pengeluaran.
- **Transaction Management:** Pencatatan, pengubahan, penghapusan, pencarian, dan filter transaksi.
- **Financial Reports:** Laporan keuangan berdasarkan periode tertentu.
- **PDF Export:** Mengunduh laporan keuangan dalam format PDF.
- **Responsive Interface:** Tampilan yang dapat menyesuaikan ukuran layar.

## Teknologi

| Teknologi | Kegunaan |
|---|---|
| PHP 8.2+ | Bahasa pemrograman |
| Laravel 12 | Framework backend |
| MySQL | Database |
| Blade | Template engine |
| Bootstrap 5 | UI framework |
| JavaScript | Interaktivitas |
| Chart.js | Visualisasi grafik |
| Laravel DomPDF | Export laporan PDF |
| Git & GitHub | Version control |

## Hak Akses Pengguna

Aplikasi memiliki tiga jenis role dengan hak akses berbeda.

| Fitur | Admin | Finance | Viewer |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ |
| Melihat kategori | ✓ | ✓ | ✓ |
| Mengelola kategori | ✓ | - | - |
| Melihat transaksi | ✓ | ✓ | ✓ |
| Menambah transaksi | ✓ | ✓ | - |
| Mengubah transaksi | ✓ | ✓ | - |
| Menghapus transaksi | ✓ | ✓ | - |
| Melihat laporan | ✓ | ✓ | ✓ |
| Export PDF | ✓ | ✓ | ✓ |
| Manajemen pengguna | ✓ | - | - |

## Struktur Database

Aplikasi menggunakan tiga tabel utama:

1. **users** — Menyimpan informasi pengguna dan role.
2. **categories** — Menyimpan kategori pemasukan dan pengeluaran.
3. **transactions** — Menyimpan data transaksi keuangan, termasuk pengguna pencatat dan kategori transaksi.

Relasi database:
- User memiliki banyak transaksi (*One to Many*).
- Category memiliki banyak transaksi (*One to Many*).
- Transaction dimiliki oleh satu User dan satu Category (*Many to One*).

## Instalasi dan Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/lanateguh27/finance-management-system.git
```

### 2. Masuk ke Direktori Project

```bash
cd finance-management-system
```

### 3. Install Dependency

```bash
composer install
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows CMD:

```cmd
copy .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finance_management
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `finance_management` melalui MySQL atau phpMyAdmin.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel database sekaligus mengisi data awal aplikasi.

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Akun Pengujian

Gunakan akun berikut untuk mencoba fitur berdasarkan masing-masing role.

| Role | Email | Password |
|---|---|---|
| Admin | admin@finance.com | password123 |
| Finance | finance@finance.com | password123 |
| Viewer | viewer@finance.com | password123 |

**Catatan:** Akun di atas merupakan akun untuk kebutuhan pengujian. Ganti password sebelum digunakan pada lingkungan produksi.

## Validasi dan Keamanan

Beberapa mekanisme keamanan yang diterapkan:

- Validasi input pada proses pengelolaan data.
- Password pengguna disimpan menggunakan hashing.
- Middleware autentikasi untuk membatasi akses halaman.
- Role middleware untuk mengatur hak akses pengguna.
- CSRF protection pada form.
- Validasi kesesuaian tipe kategori dengan tipe transaksi.
- File `.env` dan credential sensitif tidak disertakan dalam repository.

## Developer

**Teguh Maulana Pramudya Raharjo**

GitHub: [@lanateguh27](https://github.com/lanateguh27)

Repository: [Finance Management System](https://github.com/lanateguh27/finance-management-system)

---

*Developed as a Laravel-based web application project.*