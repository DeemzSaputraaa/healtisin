# Healtisin AI

Asisten kesehatan berbasis AI (chatbot) untuk konsultasi kesehatan berbahasa Indonesia.

Dibangun dengan **Laravel 11**, **Google Gemini API**, dan **Midtrans** sebagai payment gateway.

---

## Fitur Utama

- **Chat AI Kesehatan** — konsultasi gejala dengan konteks dataset penyakit tropis & tidak menular di Indonesia
- **Riwayat Chat** — kelola, edit, regenerate, dan hapus percakapan
- **Autentikasi** — register dengan verifikasi OTP email, login, lupa password, Google OAuth
- **Langganan Pro** — paket 1/3/6/12 bulan dengan pembayaran via Midtrans
- **Panel Admin** — kelola user, admin, transaksi, konten situs, pricing, dan AI training
- **System Log** — pencatatan log ke database dan file

---

## Persyaratan

| Komponen | Versi |
|---|---|
| PHP | 8.2+ (disarankan 8.3) |
| Composer | 2.x |
| Node.js | 18+ |
| MySQL / MariaDB | 8.0+ / 10.4+ |

Ekstensi PHP yang dibutuhkan: `pdo_mysql`, `openssl`, `mbstring`, `fileinfo`, `curl`, `gd` atau `exif`.

---

## Cara Menjalankan

### 1. Clone & install dependensi

```bash
git clone <url-repo-anda>
cd healtisin

composer install
npm install
```

### 2. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Lalu buka `.env` dan isi kredensial berikut (lihat bagian [Konfigurasi API](#konfigurasi-api)).

### 3. Siapkan database

Buat database MySQL:

```sql
CREATE DATABASE db_healtisin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_healtisin
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan seeder:

```bash
php artisan migrate
php artisan db:seed
```

> Seeder bersifat **idempotent** — aman dijalankan berulang tanpa error duplikasi.

### 4. Build aset frontend

```bash
npm run build
```

### 5. Jalankan aplikasi

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000**

Untuk development dengan auto-reload (server + queue + log viewer + Vite sekaligus):

```bash
composer run dev
```

---

## Akun Default

Tersedia setelah menjalankan `php artisan db:seed`:

| Peran | Username | Password | Halaman |
|---|---|---|---|
| User | `healtisin` | `12345` | `/home` |
| Admin | `admin.healtisin` | `12345` | `/admin/dashboard` |

> ⚠️ **Ganti password ini sebelum deploy ke production.**

---

## Konfigurasi API

Semua kredensial diisi di file `.env` (**jangan pernah commit file ini**).

### Google Gemini (wajib untuk fitur chat)

Dapatkan API key di [Google AI Studio](https://aistudio.google.com/app/apikey).

```env
GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.0-flash
```

### Midtrans (wajib untuk pembayaran)

Daftar di [Midtrans](https://dashboard.midtrans.com/) lalu ambil Server Key & Client Key dari menu Settings → Access Keys.

```env
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Untuk menguji callback pembayaran dari localhost, gunakan tunnel seperti [ngrok](https://ngrok.com/) dan daftarkan URL `https://<domain-ngrok>/payment/notification` di dashboard Midtrans.

### Google OAuth (opsional, untuk login Google)

Buat OAuth Client ID di [Google Cloud Console](https://console.cloud.google.com/apis/credentials).

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/callback
```

### Email / SMTP (wajib untuk OTP registrasi)

Contoh menggunakan Gmail App Password:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="Healtisin AI"
```

Untuk development, lebih mudah pakai:

```env
MAIL_MAILER=log
```

Kode OTP akan muncul di `storage/logs/laravel.log` alih-alih dikirim via email.

---

## Struktur Proyek

```
app/
├── Constants/          # Keyword & pattern untuk AI
├── helpers/            # Helper log & teks
├── Http/
│   ├── Controllers/    # Controller utama & Auth/ & Admin/
│   └── Middleware/     # SetLocale, CheckUserActivation, dll.
├── Jobs/               # ProcessFineTuning (queue job)
├── Models/             # User, Admin, ChatHistory, Payment, dll.
└── Services/           # MedicalDataset, Otp, ResponseValidation, Translation

database/
├── migrations/         # Skema database
└── seeders/            # Data awal (idempotent)

resources/
├── views/              # Blade templates
├── js/                 # app.js, dark-mode.js, translate.js
└── css/

routes/
└── web.php             # Semua route aplikasi
```

---

## Alur Kerja Singkat

### Chat AI

```
User kirim pesan → ChatController::sendMessage()
  → ambil konteks percakapan (6 pesan terakhir)
  → cocokkan dataset medis lokal (MedicalDatasetService)
  → susun prompt sesuai pola pertanyaan
  → kirim ke Gemini API
  → validasi respons (ResponseValidationService)
  → simpan ke chat_histories
```

### Pembayaran

```
Pilih paket → processPayment()
  → buat record Payment (status unpaid, expired 24 jam)
  → generate Snap Token Midtrans
  → user bayar
  → webhook /payment/notification (verifikasi signature SHA512)
  → status: paid / unpaid / expired
```

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `No connection could be made ... mysql` | Pastikan MySQL sudah berjalan |
| `Duplicate entry` saat seeding | Sudah diperbaiki — seeder kini idempotent |
| Halaman tampil tanpa CSS | Jalankan `npm run build` |
| Chat tidak merespons | Periksa `GEMINI_API_KEY` di `.env` |
| OTP tidak terkirim | Set `MAIL_MAILER=log` dan cek `storage/logs/laravel.log` |
| Foto profil / bukti bayar tidak muncul | Jalankan `php artisan storage:link` |

---

## Keamanan

- **Jangan commit file `.env`.** File ini sudah masuk `.gitignore`.
- Jika kredensial pernah ter-commit, **segera rotasi/revoke** key tersebut di dashboard masing-masing layanan.
- Ganti password akun default sebelum production.

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
