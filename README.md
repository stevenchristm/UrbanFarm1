<h1 align="center">🌱 UrbanFarm (Smart Cultivation Ecosystem)</h1>

<p align="center">
  Sistem Manajemen Agronomi Cerdas & Komunitas Petani Digital untuk ekosistem urban. Kini hadir dengan integrasi <b>Groq AI</b>, sistem penjadwalan dinamis, dan <i>Aesthetic Glassmorphism UI</i>.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Groq_AI-000000?style=for-the-badge&logo=openai&logoColor=white" alt="Groq AI" />
</p>

---

## 📄 Deskripsi Sistem

Project ini dirancang sebagai platform lengkap untuk manajemen lahan dan edukasi botani bagi petani modern. **UrbanFarm** menawarkan sinkronisasi jadwal secara *real-time*, asisten AI cerdas berbasis Groq, dan desain antarmuka yang sangat premium.

* **Frontend**: Blade Templating dengan Tailwind CSS & Vanilla JavaScript untuk optimasi DOM tinggi.
* **Backend**: Laravel Framework dengan arsitektur MVC yang kuat dan aman.
* **Database**: MySQL Relasional dengan skema operasional lengkap (Users, Katalog, Lahan, Penjadwalan).
* **AI Engine**: Terintegrasi secara penuh dengan **Groq API** (Llama-3) untuk pembuatan *lifecycle* tanaman dan interaksi *chatbot* pakar botani.

---

## 🎨 Premium Design Language: "Glassmorphism & Nature"

Sistem ini menggunakan bahasa desain eksklusif yang menggabungkan elemen alam dengan antarmuka modern:

* **High-End Glassmorphism**: Panel transparan dengan efek blur tinggi (`backdrop-filter: blur(24px)`) dan border kaca halus (`border-white/20`).
* **Micro-interactions**: Efek pantulan cahaya (*glossy shine sweeps*), *staggered entrance fade-up*, dan *hover* dinamis pada ikon/list menu.
* **Nature Color Palette**: Gradasi warna hijau zamrud (*emerald*) dan hijau hutan yang memberikan nuansa asri, premium, dan profesional.
* **Responsive Mastery**: Antarmuka yang tetap elegan baik di layar desktop lebar maupun perangkat ponsel.

---

## 🛠️ Fitur Produksi Terkini

* **AI Agronomist Chat**: Asisten pintar berbasis Llama-3 (Groq API) yang siap menjawab segala pertanyaan seputar botani, hama, dan pemupukan.
* **Dynamic AI Lifecycle**: Durasi panen dan daftar tugas (*tasks*) harian di-"Alur Kerja" digenerate secara spesifik untuk setiap tanaman menggunakan kecerdasan buatan, bukan angka statis.
* **Global CMS & Live Config**: Admin dapat mengubah Judul, Subjudul, Teks Pro Tips, hingga mengunggah **Logo Aplikasi** secara langsung dari Dashboard tanpa menyentuh kode sama sekali.
* **Video Edukasi Interaktif**: Halaman Katalog (Edukasi Bibit) dilengkapi pemutar *embedded video YouTube* untuk lebih dari 20+ jenis tanaman.
* **Real-time Notifications (Reverb)**: Pemberitahuan *toast global* ketika ada jadwal tanaman yang harus dikerjakan hari ini, berjalan asinkronus menggunakan Laravel Reverb.
* **Komunitas Petani Digital**: Fitur jejaring sosial sederhana untuk melihat petani aktif lainnya (menggunakan *role filtering* secara otomatis).

---

## 🔑 Akun Akses

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@urbanfarm.com` | `admin123` |
| **Petani (User)** | `user@urbanfarm.com` (atau register baru) | `user123` |

---

## 🚀 Instalasi & Cara Menjalankan

### 1. Prasyarat
* **PHP** (v8.2+)
* **Composer** (v2+)
* **Node.js** (v18+)
* **MySQL/MariaDB** (XAMPP/Laragon direkomendasikan)
* **Groq API Key** (Daftar di console.groq.com)

### 2. Setup Database
1. Buka **phpMyAdmin** atau *Database Client* favorit Anda.
2. Buat database baru bernama `urban_farm`.

### 3. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` lalu sesuaikan konfigurasi berikut:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urban_farm
DB_USERNAME=root
DB_PASSWORD=

GROQ_API_KEY=masukkan_api_key_groq_anda_di_sini
```

### 4. Build & Jalankan Server

Buka terminal/CMD di dalam folder proyek, lalu jalankan perintah berikut secara berurutan:

```bash
# 1. Install dependensi PHP & Node
composer install
npm install

# 2. Generate Application Key & Link Storage
php artisan key:generate
php artisan storage:link

# 3. Migrasi & Seeding Database (Penting untuk data awal & Katalog AI)
php artisan migrate:fresh --seed

# 4. Build assets CSS/JS
npm run build
# Atau gunakan 'npm run dev' untuk mode development

# 5. Jalankan Web Server
php artisan serve
```

> **Catatan Real-time**: Jika Anda ingin menjalankan fitur *real-time notifications*, buka terminal tambahan dan jalankan `php artisan reverb:start`.

Akses Aplikasi di: [http://localhost:8000](http://localhost:8000)

---

## 📂 Struktur Proyek Terbaru

```text
UrbanFarm/
├── app/
│   ├── Http/Controllers/   # Logika Bisnis (AiController, JadwalController, dll)
│   └── Models/             # Skema Relasi Database
├── bootstrap/
├── config/                 # Pengaturan global & Reverb
├── database/
│   ├── migrations/         # Struktur Tabel
│   └── seeders/            # Dummy Data & Data Katalog Tanaman
├── public/
│   └── storage/            # Tempat upload logo aplikasi (Symlink)
├── resources/
│   ├── css/
│   │   └── app.css         # Tailwind & Aesthetic Frost CSS Styles
│   ├── js/
│   └── views/
│       ├── admin/          # Antarmuka Admin Panel (Manajemen Teks)
│       ├── layouts/        # Sidebar, Topbar, & Template Utama
│       ├── katalog/        # Modul Edukasi Bibit
│       ├── jadwal/         # Modul Alur Kerja & Progress AI
│       └── ai/             # Interface Chatbot Llama-3
├── routes/
│   ├── web.php             # Rute Halaman & Middleware
│   └── channels.php        # Konfigurasi WebSocket
├── .env                    # Environment Variables
└── package.json
```
