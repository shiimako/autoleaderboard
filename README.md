# Auto Leaderboard Block (block_autoleaderboard) for Moodle

Plugin ini menyediakan sebuah blok Moodle yang berfungsi sebagai "pintu gerbang" ke halaman papan peringkat (leaderboard) yang dinamis dan real-time untuk kursus.


## ✅ Fitur Utama

* **Real-Time Updates**: Papan peringkat secara otomatis me-refresh datanya setiap 10 detik tanpa perlu memuat ulang halaman, menjaga kompetisi tetap hidup dan menarik.
* **Antarmuka Bertab**: Pengguna dapat dengan mudah beralih antara leaderboard untuk **Seluruh Kursus** dan leaderboard untuk **setiap Grup** yang ada di dalam kursus.
* **Blok Minimalis**: Blok yang ditampilkan di halaman kursus sangat bersih, hanya berisi satu tombol untuk mengakses halaman leaderboard utama, sehingga tidak mengganggu konten kursus.
* **Mesin Peringkat Canggih**: Plugin ini sepenuhnya ditenagai oleh `local_leaderboard` sebagai sumber datanya, memanfaatkan sistem peringkat 3-lapis yang adil (Nilai Akhir > Waktu > Poin XP).
* **Tampilan Detail**: Menampilkan peringkat secara transparan dengan menyajikan kolom untuk Poin XP, Nilai, dan Waktu Pengumpulan secara terpisah.


## ⚙️ Persyaratan & Ketergantungan

* Moodle 5.0 atau yang lebih baru.
* **WAJIB**: Plugin **`local_leaderboard`** harus diinstal dan aktif terlebih dahulu. Plugin ini tidak akan berfungsi tanpanya.
* **(Opsional)** Plugin **Level Up!** (`block_xp`) untuk mengaktifkan pemeringkatan berbasis Poin Pengalaman.

## 💾 Instalasi

Proses instalasi harus dilakukan secara berurutan:

1.  **Instal Dependensi**: Pastikan Anda sudah menginstal plugin `local_leaderboard` terlebih dahulu.
2.  **Instal Blok Ini**:
    * Unduh file ZIP plugin ini.
    * Ekstrak isinya ke dalam folder `[folder-moodle-anda]/blocks/`.
    * Pastikan nama folder hasil ekstraksi adalah `autoleaderboard`. Path akhirnya harus: `blocks/autoleaderboard/`.
3.  **Selesaikan Instalasi**: Masuk ke Moodle sebagai admin dan pergi ke `Site administration → Notifications` untuk menjalankan proses instalasi database.

## 🛠️ Cara Penggunaan

1.  Masuk ke halaman kursus yang diinginkan dan nyalakan mode edit (**Turn editing on**).
2.  Di panel blok (biasanya di sisi kanan), klik **Add a block**.
3.  Pilih **"Auto Leaderboard"** dari daftar.
4.  Sebuah blok baru dengan judul "Course Leaderboard" dan sebuah tombol akan muncul.
5.  Klik tombol **"View Leaderboard"** untuk membuka halaman leaderboard utama yang real-time.

## 📄 Lisensi

Plugin ini dirilis di bawah lisensi GNU GPL v3 atau yang lebih baru.
