# Kierbie Chatbot

Kierbie Chatbot adalah produk buatan Indonesia berbasis Laravel dan BotMan yang menyediakan dua layanan utama:
1. **Pencarian Hadits:** Mencari dan menampilkan hadits berdasarkan kitab dan nomor menggunakan integrasi API Hadits.
2. **Booking Layanan Perbaikan:** Membantu pengguna melakukan booking untuk perbaikan HP, Laptop, dan PC.

Bot ini dapat dihubungkan ke berbagai platform messaging, termasuk Telegram, melalui library [BotMan](https://botman.io/).

## Fitur Utama

- **Pencarian Hadits (`/islam`, `/hadist`, `/muslim`, `/kitab`)**
  Pilih salah satu dari 6 Kitab utama (Bukhari, Muslim, Abu Daud, Tirmidzi, Nasai, Ibnu Majah), masukkan nomor hadits, dan bot akan merespon dengan text arab, terjemahan Indonesia, dan judul pembahasan.

- **Pemesanan Layanan Servis (`/hai`, `/halo`)**
  Minta user mengisi Nama, Email, dan No. HP. Selanjutnya, tanyakan jenis perangkat (HP, Laptop, PC) dan bot akan mengeluarkan ringkasan pesanan.

- **Informasi / Bantuan (`/tentang`, `/lapor`)**
  Informasi seputar penciptaan bot dan kemana user dapat melaporkan bug (pakarbitcoin@gmail.com).

## Persyaratan Sistem

- PHP ^7.3 | ^8.0
- Composer

## Instalasi & Konfigurasi

1. **Clone repository ini:**
   ```bash
   git clone <url-repo-ini>
   cd <folder-repo>
   ```

2. **Install dependensi melalui Composer:**
   ```bash
   composer install
   ```

3. **Salin file `.env.example` menjadi `.env`:**
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Token Telegram:**
   Buka file `.env` kamu, dan tambahkan baris berikut di paling bawah. Masukkan Token API dari BotFather Telegram milikmu.
   ```env
   TELEGRAM_TOKEN=123456789:ABCdefGHIjklMNOpqrSTUvwxYZ
   ```

6. **Jalankan Server:**
   ```bash
   php artisan serve
   ```
   *Catatan:* Karena Telegram membutuhkan URL `https://` yang valid untuk webhook, kamu perlu mengekspos localhost kamu menggunakan alat seperti **Ngrok**:
   ```bash
   ngrok http 8000
   ```

7. **Set Webhook Telegram (Opsional):**
   Kamu bisa memanggil endpoint API telegram untuk set webhook kamu ke URL ngrok kamu. Contoh:
   `https://api.telegram.org/bot<TOKEN_KAMU>/setWebhook?url=https://<URL_NGROK_KAMU>/botman`

## Struktur Kode yang Relevan

- `app/Http/Controllers/BotManController.php` - Endpoint utama penerima webhook dan routing perintah `hears`.
- `app/Conversations/` - Berisi class-class untuk alur percakapan:
  - `ExampleConversation.php`: Logika untuk pencarian hadits.
  - `IntroductionConversation.php`: Menanyakan Nama, Email, dan HP.
  - `SelectServiceConversation.php`: Memilih layanan servis.
  - `BookingConversation.php`: Menampilkan ringkasan pesanan.
- `routes/botman.php` & `routes/web.php` - File pendefinisi URL routes `/botman`.

## Kontribusi dan Laporan Bug

Jika menemukan error, gunakan command `/lapor` di bot atau kirim email ke `pakarbitcoin@gmail.com`. Terimakasih!
