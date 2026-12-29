# Dear Coffee

Situs demo sebuah kafe fiktif dengan **AI Barista** sebagai pusatnya. Tamu mengobrol dengan barista AI, sementara menu, tempat duduk, fasilitas, informasi, dan reservasi meja mengelilingi percakapan itu. Barista menjawab dari data kafe yang terkontrol, mencari menu sesuai selera atau kebutuhan diet, mengecek ketersediaan meja, membuat permintaan reservasi, dan menyerahkan percakapan ke tim bila perlu. Staf mengelola semuanya lewat panel admin.

Satu aplikasi bisa melayani beberapa kafe. Setiap kafe punya halaman sendiri di `/{cafeSlug}`.

Dear Coffee diturunkan dari Cafe AI. Database, logika bisnis, dan nama route dipertahankan; identitas dan seluruh tampilan dibuat baru.

## Fitur

### Sisi tamu
- **Satu pertanyaan di beranda**: kolom tanya besar di atas ilustrasi teras, dengan empat kartu pintasan bergambar. Setelah tamu bertanya, kartu itu berubah menjadi percakapan. Di halaman lain barista menunggu di balik satu tombol chat.
- **Efek suara** kecil setelah aksi tamu (bisa dimatikan).
- **Tiga bahasa**: Indonesia (`id`), Inggris (`en`), dan Jepang (`ja`), dipilih lewat parameter `?lang=`.
- **Menu**: daftar per kategori (kopi, non-kopi, teh, makanan, camilan, dessert) dengan harga, tag diet, alergen, dan penanda "habis".
- **Tempat duduk**: area indoor, outdoor, bar, dan ruang privat, lengkap dengan kapasitas, fasilitas, dan biaya reservasi.
- **Chat dengan AI Barista**
  - Tahu di halaman mana tamu berada (menu atau area duduk yang sedang dilihat, form reservasi yang sedang diisi), jadi bisa menjawab "menu ini".
  - Menjawab dalam bahasa yang ditulis tamu.
  - Menampilkan kartu menu, area duduk, dan ketersediaan langsung di dalam chat.
  - Pertanyaan bisa diketik atau diucapkan lewat mikrofon (pengenalan suara bawaan browser). Balasan hanya berupa teks.
- **Reservasi meja**: pilih tanggal dan sesi 2 jam, jumlah tamu, area duduk, lalu kirim permintaan reservasi (status awal `pending`). Tidak ada pembayaran di muka.
- **Demo mesin kopi**: pilih kopi, konfirmasi satu cangkir, lalu pantau antrean dan animasi pembuatan sampai siap diambil. Pesanan tersimpan terpisah dari reservasi dan hanya dapat diakses melalui sesi pemesan.

### Simulator mesin kopi

Pada instalasi yang sudah ada, jalankan `php artisan migrate` untuk menambahkan tabel pesanan dan `npm run build` untuk memperbarui aset (atau gunakan Vite saat development). Buka detail menu kategori kopi yang aktif dan tersedia, lalu pilih **Pesan kopi**. Tautan **Lihat pesanan terakhir** tersedia pada navigasi menu setelah memesan.

Setiap kafe memiliki satu mesin simulasi. Pesanan masuk antrean secara atomik; mesin yang sedang kosong memiliki jeda pengiriman sekitar 3 detik, kemudian setiap cangkir diproses selama 30 detik. Halaman memperbarui status setiap 3 detik, mencoba kembali ketika koneksi gagal, dan berhenti ketika siap. Waktu proses disimpan di server sehingga memuat ulang atau menutup halaman tidak mengulang antrean. Simulator tidak memerlukan queue worker; status tersimpan diselaraskan ketika halaman pelacakan atau endpoint status dibaca.

Antarmuka HTTP di bawah `/{cafeSlug}/orders`:

- `GET /create?menu_item_id=...`: ringkasan dan form konfirmasi.
- `POST /`: membuat satu pesanan dengan `menu_item_id` dan UUID `request_key`; pengulangan kunci pada sesi dan kafe yang sama mengembalikan pesanan semula. Harga selalu dibaca dari menu di server. Form diarahkan ke halaman pelacakan; permintaan JSON memperoleh snapshot dan `tracking_url`.
- `GET /{reference}` dan `GET /{reference}/status`: halaman pelacakan dan snapshot JSON, keduanya dibatasi ke sesi pemesan serta kafe terkait. Status: `queued`, `brewing`, `ready`.

Seluruh proses ditandai sebagai **Simulasi mesin kopi**: belum ada pembayaran, video, kustomisasi resep, pesanan lewat AI barista, atau perintah ke perangkat fisik. Logika penjadwalan dan progres ada di `app/Modules/Coffee/Support/CoffeeMachineSimulator.php`; integrasi perangkat perlu menggantikan perilaku berbasis waktu dengan informasi mesin aktual.

### Sisi admin (`/admin`)
- Dashboard ringkasan.
- CRUD **menu** (harga, kategori, tag, alergen, tandai habis).
- CRUD **area duduk** (kapasitas, biaya reservasi, minimum belanja, gambar).
- CRUD **knowledge items**, yaitu basis pengetahuan yang menjadi sumber jawaban barista (kebijakan, fasilitas, acara, lokasi, FAQ).
- Daftar **reservasi** dan ubah statusnya (`pending`, `confirmed`, `cancelled`). Membatalkan reservasi mengembalikan mejanya ke inventori.
- **Handover**: percakapan yang diserahkan barista ke tim. Staf bisa membalas langsung ke tamu dan menandainya selesai.
- Peran pengguna per kafe: `owner` dan `staff`.

## Cara kerja AI Barista

Kode ada di [app/Modules/Assistant/](app/Modules/Assistant) (model, prompt, tool) dan [app/Modules/Conversation/](app/Modules/Conversation) (satu giliran percakapan).

- **[ReplyToGuest](app/Modules/Conversation/Actions/ReplyToGuest.php)** menjalankan satu giliran percakapan dan menyimpan riwayatnya di database. Ia memanggil model lewat [ModelGateway](app/Modules/Assistant/Gateway/ModelGateway.php), yaitu endpoint chat yang kompatibel dengan OpenAI (LM Studio atau Ollama yang di-host sendiri), lalu menjalankan loop tool-calling (maksimal 6 putaran per giliran). Request dikirim dengan `reasoning_effort=none` agar model tidak melakukan fase berpikir panjang. Seluruh giliran dibatasi 85 detik supaya muat dalam batas 100 detik Cloudflare. Semua anggaran ini ada di [config/assistant.php](config/assistant.php). Prompt disusun oleh [PromptComposer](app/Modules/Assistant/Prompt/PromptComposer.php).
- **[ToolRegistry](app/Modules/Assistant/Tools/ToolRegistry.php)** adalah daftar putih alat yang bisa dipanggil model; satu alat satu kelas di [Handlers/](app/Modules/Assistant/Tools/Handlers). Semua fakta kafe, menu, harga, dan ketersediaan meja harus lewat sini, karena model sendiri tidak dipercaya menyimpan data apa pun.

  | Tool                         | Fungsi                                                                   |
  | ---------------------------- | ------------------------------------------------------------------------ |
  | `search_knowledge`           | Mencari di knowledge base kafe                                           |
  | `search_menu`                | Mencari menu menurut kata kunci, kategori, kebutuhan diet, atau anggaran |
  | `get_menu_item`              | Detail satu menu: harga, alergen, status habis                           |
  | `search_seating`             | Mencari area duduk yang cocok dengan tanggal, jumlah tamu, dan sesi      |
  | `check_table_availability`   | Cek ketersediaan meja dan biaya reservasi untuk satu sesi                |
  | `create_reservation_request` | Membuat permintaan reservasi meja                                        |
  | `request_human_handover`     | Menyerahkan percakapan ke tim                                            |

- **[ContentGuard](app/Modules/Conversation/Support/ContentGuard.php)** adalah pengaman deterministik di kode. Pesan yang kasar, bersifat seksual, atau ilegal (Indonesia, Inggris, Jepang) dijawab dengan balasan baku tanpa sampai ke model. Balasan model yang masih memuat kata-kata tersebut juga diganti. Pola dibuat sempit supaya pertanyaan kafe yang wajar tidak ikut terblokir.
- **Harga tanpa sumber ditolak**: balasan yang memuat angka harga atau placeholder yang tidak berasal dari tool akan ditantang, supaya model tidak mengarang harga.
- **Alergi**: barista hanya mengulang alergen dari data menu, tidak pernah menyatakan sebuah hidangan "aman", dan mengarahkan tamu dengan alergi serius ke tim.
- **Handover**: alasan yang didukung adalah `special_request`, `complaint`, `group_reservation`, `private_event`, `custom_order`, `payment_issue`, dan `low_confidence`.

## Teknologi

- PHP 8.4.1+, Laravel 13
- SQLite sebagai database bawaan. Session, cache, dan queue memakai driver `database`
- Vite 8 dan Tailwind CSS 4 untuk frontend, dengan JavaScript vanilla (tanpa framework) di `resources/js/`
- Font Young Serif dan Figtree (Bunny Fonts), ilustrasi SVG di `public/images/`
- LLM lokal lewat HTTP (endpoint kompatibel OpenAI)
- PHPUnit 12 untuk tes, Laravel Pint untuk format kode

## Memulai

### Prasyarat
PHP 8.4.1+ dengan ekstensi SQLite, Composer, dan Node.js 22.12+ dengan npm. Untuk fitur chat AI, Anda juga perlu server LLM yang kompatibel dengan OpenAI (lihat bagian berikutnya).

### Instalasi

```bash
composer setup
```

Perintah itu menjalankan `composer install`, menyalin `.env.example` ke `.env`, membuat `APP_KEY`, menjalankan migrasi, lalu `npm install` dan `npm run build`.

Isi data demo (hanya jalan di environment `local` dan `testing`):

```bash
php artisan db:seed
```

Seeder membuat kafe demo **Dear Coffee** (slug `dear-coffee`) dengan 16 menu, 4 area duduk, inventori meja untuk 60 hari ke depan, dan knowledge items dalam tiga bahasa.

### Menjalankan

```bash
composer dev
```

Perintah ini menjalankan semua proses development lewat `php artisan dev`. Daftar prosesnya bisa dilihat dengan `php artisan dev:list`.

| Halaman         | URL                             |
| --------------- | ------------------------------- |
| Halaman pembuka | `http://localhost:8000/`        |
| Kafe demo       | `http://localhost:8000/dear-coffee` |
| Admin           | `http://localhost:8000/admin`   |

Akun admin demo (hanya untuk lokal, jangan dipakai di produksi):

```
email    : owner@dearcoffee.test
password : password
```

### Konfigurasi LLM

Atur di `.env`:

```dotenv
LOCAL_LLM_BASE_URL=   # mis. http://127.0.0.1:1234 (LM Studio) atau http://127.0.0.1:11434 (Ollama)
LOCAL_LLM_API_KEY=    # kosongkan jika server tidak memakai autentikasi
LOCAL_LLM_MODEL=      # nama model yang dimuat di server
```

Model harus mendukung function calling. Tanpa konfigurasi ini, halaman kafe tetap jalan tetapi chat barista tidak bisa menjawab.

Kalau perlu, ubah juga `APP_NAME`, `APP_URL`, dan `APP_TIMEZONE` (bawaan `Asia/Jakarta`).

### Mencoba barista dari terminal

```bash
php artisan barista:chat dear-coffee --locale=id
```

Pilihan `--locale` adalah `id`, `en`, atau `ja`. Cara ini berguna untuk menguji loop tool-calling tanpa membuka browser.

## Endpoint utama

| Method | Path                                         | Keterangan                   |
| ------ | -------------------------------------------- | ---------------------------- |
| GET    | `/{cafeSlug}`                                | Beranda kafe                 |
| GET    | `/{cafeSlug}/menu`, `/menu/{itemSlug}`       | Daftar dan detail menu       |
| GET    | `/{cafeSlug}/seating`, `/seating/{areaSlug}` | Daftar dan detail area duduk |
| GET    | `/{cafeSlug}/facilities`, `/facilities/{id}` | Fasilitas dan layanan        |
| GET    | `/{cafeSlug}/info`, `/staff`, `/reservation` | Info, tim, reservasi         |
| POST   | `/{cafeSlug}/reservation/quote`              | Cek ketersediaan dan biaya   |
| POST   | `/{cafeSlug}/reservation`                    | Kirim permintaan reservasi   |
| POST   | `/{cafeSlug}/barista/start`                  | Mulai percakapan             |
| POST   | `/{cafeSlug}/barista/message`                | Kirim pesan ke barista       |
| GET    | `/{cafeSlug}/barista/history`                | Riwayat percakapan           |

Endpoint barista dan reservasi dibatasi laju (rate limit). Pembatas barista didefinisikan di [AppServiceProvider](app/Providers/AppServiceProvider.php), dan login admin dibatasi 5 percobaan per menit.

## Struktur proyek

```
app/
  Console/Commands/     barista:chat
  Http/
    Controllers/        halaman tamu, Api/ (chat dan reservasi JSON), Admin/, Auth/
    Middleware/         ResolveCafe (slug ke kafe dan bahasa), AssignRequestId
    Requests/           Form Request: Admin/, Api/, Auth/
  Models/               Cafe, MenuItem, SeatingArea, TableInventory, Reservation, Conversation, HandoverRequest, ...
  Modules/              satu folder per konteks: Actions/, Queries/, Support/, Enums/, Presenters/
    Assistant/          Gateway/ (model), Prompt/, Tools/ (daftar putih alat + Handlers/)
    Conversation/       balasan tamu, handover, ContentGuard
    Experience/         data halaman tamu (teks, navigasi, ilustrasi)
    Menu/ Seating/ Knowledge/ Reservation/ Operations/
  Policies/             satu kafe hanya mengelola datanya sendiri
  Support/              SearchText, Text, Ui/ (kelas gaya komponen)
config/                 cafe.php (bahasa), assistant.php (anggaran AI)
database/
  factories/            satu factory per model
  migrations/           skema (kafe, menu, tempat duduk, knowledge, percakapan, reservasi)
  seeders/              satu seeder per model, dipanggil berurutan oleh DatabaseSeeder
deploy/                 contoh nginx, PHP, supervisor, dan env produksi
lang/{id,en,ja}/        semua teks halaman tamu, validasi reservasi, dan pesan handover
public/images/          scenes/, menu/, seating/ (ilustrasi SVG)
resources/
  css/                  theme.css (token admin), base.css, site.css + site/ (halaman tamu)
  js/                   app.js (satu Alpine.start), barista, reservation, coffee-order, sound, shared/, ui/
  views/                halaman tamu (cafe/), admin (admin/), components/{layouts,ui,navigation}
scripts/                check-ui-conventions.mjs (npm run lint:ui)
tests/
  Feature/, Unit/, Support/, js/
```

## Desain dan ilustrasi

Aturan visual (warna, huruf, tata letak, komponen) dicatat di [DESIGN.md](DESIGN.md).

Gambar menu dan area duduk diacu dari kolom `image_url` (path di bawah `public/` atau URL penuh), jadi foto asli bisa dipakai langsung dari panel admin. Ilustrasi SVG bawaan di `public/images/` masih warisan Cafe AI. Ikon situs ada di `public/favicon.svg`.

## Pengujian

```bash
composer test
```

Atau jalankan satu berkas:

```bash
php artisan test --compact tests/Feature/BaristaChatTest.php
```

Cakupan tes: akses admin, chat barista (termasuk giliran dengan `FakeModelGateway`), daftar putih tool, tool menu dan reservasi, permintaan reservasi, `ResolveCafe`, halaman tamu, dan `ContentGuard`.

Sisi frontend punya dua pemeriksaan Node tanpa dependensi tambahan:

```bash
npm run lint:ui   # warna admin dan UI kit hanya boleh lewat token di theme.css
npm run test:ui   # klien API dan aturan lint
```

## Gaya kode

```bash
vendor/bin/pint --dirty
```

## Deployment

- Produksi memakai image dari `Dockerfile` (FrankenPHP, port 8080, user non-root) dengan `compose.staging.yaml` atau `compose.production.yaml`. Isi `.env` mengikuti `deploy/env.production.example`.
- Database SQLite ada di volume `/var/lib/dear-coffee`. Container tidak menjalankan migrasi sendiri: buat filenya dan jalankan `php artisan migrate --force` secara manual.
- Scheduler berjalan di container yang sama dengan web.
- `php artisan db:seed` tidak mengisi apa pun di produksi. Untuk data demo, jalankan sekali `php artisan cafe:seed-demo`; perintah itu meminta password owner.
- File nginx dan supervisor di `deploy/` hanya untuk pemasangan VPS tanpa container.
- Pastikan server aplikasi bisa menjangkau `LOCAL_LLM_BASE_URL`. Pada setup saat ini endpoint LLM diakses lewat Tailscale.
- Karena ada batas 100 detik dari Cloudflare, jangan menaikkan batas waktu respons barista melebihi 85 detik.

### Rilis

Merge ke `main` otomatis merilis ke staging, lalu ke production.

**Rilis kilat** untuk perubahan yang sudah benar-benar yakin:

```sh
gh pr edit <nomor> --add-label flash
gh pr merge <nomor> --merge --admin
```

Rilis kilat melewati CI di PR, smoke test, dan staging. Scan image berjalan bersamaan dengan deploy; kalau gagal, rilis sudah live, jadi perbaiki atau jalankan **Rollback production**. Tes, scan secret, backup, dan health check di server tetap berjalan. Kalau versi baru tidak sehat, server memulihkan image lama, tetapi production bisa mati beberapa menit.

Perubahan migration, schema, atau SQL otomatis lewat jalur normal. Jangan pakai rilis kilat untuk perubahan login atau pembayaran.

Pipeline tidak menjalankan migrasi. Rencanakan migrasi database di staging dan production sebelum merge perubahan yang membutuhkannya, karena merge langsung menuju production.

## Lisensi

Project ini dibangun di atas [Laravel](https://laravel.com), yang berlisensi [MIT](https://opensource.org/licenses/MIT).
