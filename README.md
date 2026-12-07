<div align="center">

# ✦ MemoryMatch

### Hafalkan. Cocokkan. Kuasai papan peringkat.

Game kartu memori berbasis web dengan sistem akun, tiga tingkat kesulitan, musik latar, dan papan peringkat online.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![XAMPP](https://img.shields.io/badge/Siap%20dijalankan-XAMPP-FB7A24?logo=xampp&logoColor=white)

</div>

---

## 📑 Daftar Isi

[Tentang](#-tentang-game) · [Fitur](#-fitur-unggulan) · [Cara Bermain](#-cara-bermain) · [Sistem Skor](#-sistem-skor) · [Instalasi](#-instalasi-di-xampp) · [Struktur](#-struktur-proyek) · [Database](#-rancangan-database) · [Keamanan](#-keamanan) · [Rencana](#-rencana-pengembangan)

---

## 🎴 Tentang Game

**MemoryMatch** melatih daya ingat lewat permainan sederhana. Di awal ronde, semua kartu terbuka selama **5 detik**. Setelah itu kartu ditutup dan kamu harus mencari semua pasangan hanya dengan mengandalkan ingatan.

Semakin sedikit langkah dan semakin cepat waktunya, semakin tinggi skornya. Hasil terbaikmu tersimpan di database dan bersaing dengan pemain lain di papan peringkat.

## ✨ Fitur Unggulan

| | Fitur | Penjelasan |
|---|---|---|
| 🔐 | **Akun pemain** | Daftar dan masuk dengan username atau email. Password disimpan dalam bentuk hash |
| 🧠 | **Fase menghafal** | Semua kartu terbuka 5 detik sebelum ditutup |
| ⚡ | **3 tingkat kesulitan** | Mudah, Sedang, dan Sulit dengan jumlah kartu berbeda |
| 🎯 | **Skor dinamis** | Ada bonus kecepatan, penalti salah tebak, dan bonus penyelesaian |
| 🏆 | **Papan peringkat** | 20 pemain terbaik, dipisah per tingkat kesulitan |
| 🎵 | **Musik latar** | Instrumental yang dibuat langsung oleh browser, tanpa file MP3 |
| 📱 | **Tampilan modern** | Tema gelap dengan animasi balik kartu |

## 🕹️ Cara Bermain

```mermaid
flowchart LR
    A[Daftar atau Masuk] --> B[Pilih tingkat kesulitan]
    B --> C[Hafalkan kartu selama 5 detik]
    C --> D[Kartu ditutup]
    D --> E[Buka dua kartu]
    E -->|Cocok| F[Skor bertambah]
    E -->|Tidak cocok| G[Skor berkurang sedikit]
    F --> H{Semua cocok?}
    G --> E
    H -->|Belum| E
    H -->|Sudah| I[Skor tersimpan ke peringkat]
```

1. Buat akun, lalu masuk.
2. Pilih tingkat kesulitan di halaman permainan.
3. Hafalkan posisi semua kartu sebelum ditutup.
4. Buka dua kartu per giliran dan cari pasangan yang sama.
5. Selesaikan semua pasangan secepat dan seefisien mungkin.

| Tingkat | Jumlah kartu | Pasangan |
|---|---|---|
| 🟢 Mudah | 8 | 4 |
| 🟡 Sedang | 12 | 6 |
| 🔴 Sulit | 16 | 8 |

## 🎯 Sistem Skor

| Kejadian | Mudah | Sedang | Sulit |
|---|---|---|---|
| Pasangan cocok | +100 | +150 | +200 |
| Kartu tidak cocok | −5 | −7 | −10 |

Setiap pasangan yang cocok juga mendapat **bonus waktu** sebesar `30 − detik berjalan` (tidak pernah negatif). Saat semua pasangan ditemukan, ada **bonus penyelesaian** sebesar `200 − (langkah × 5) − detik` (tidak pernah negatif).

Urutan di papan peringkat: skor tertinggi lebih dulu, lalu langkah paling sedikit, lalu waktu tercepat. Yang dihitung hanya skor terbaik tiap pemain.

## 🚀 Instalasi di XAMPP

### Yang dibutuhkan

- [XAMPP](https://www.apachefriends.org) dengan PHP 8 atau lebih baru
- [Git](https://git-scm.com) (opsional, bisa juga mengunduh ZIP dari GitHub)

### Langkah

**1. Ambil kodenya ke folder `htdocs`**

```bash
cd C:\xampp\htdocs
git clone https://github.com/Rafiffirmansyah-251131007/memory-card.git
```

**2. Nyalakan layanan**

Buka XAMPP Control Panel, lalu klik **Start** pada **Apache** dan **MySQL**.

**3. Impor database**

1. Buka `http://localhost/phpmyadmin`
2. Pilih tab **Import**
3. Pilih file `database.sql` dari folder proyek
4. Klik **Import**

**4. Cek konfigurasi database**

Buka `config/Database.php`. Bawaannya sudah cocok dengan XAMPP standar:

| Pengaturan | Nilai bawaan |
|---|---|
| Host | `localhost` |
| Database | `memory_card_game` |
| Username | `root` |
| Password | kosong |

Jika MySQL Anda memakai password, ubah nilai `$password` di file tersebut.

**5. Mainkan**

Buka **http://localhost/memory-card/** di browser.

<details>
<summary>🛠️ <b>Ada kendala? Klik di sini</b></summary>

<br>

| Masalah | Penyebab umum dan solusi |
|---|---|
| Halaman tidak bisa dibuka | Apache belum menyala, atau nama folder tidak sama dengan yang ada di alamat URL |
| Skor gagal disimpan | MySQL belum menyala, atau `database.sql` belum diimpor |
| Tidak bisa daftar akun | Pastikan username minimal 3 karakter, email valid, dan password minimal 6 karakter |
| MySQL tidak mau menyala | Port 3306 dipakai aplikasi lain. Hentikan aplikasi itu atau ubah port di XAMPP |
| Musik tidak berbunyi | Klik tombol musik sekali. Browser memblokir suara sebelum ada interaksi pengguna |

</details>

## 🗂️ Struktur Proyek

```
memory-card/
├── assets/
│   ├── game.js           # Logika game: kartu, skor, timer
│   ├── music.js          # Musik latar buatan Web Audio
│   └── style.css         # Tampilan
├── classes/
│   ├── User.php          # Pendaftaran dan login
│   └── Score.php         # Simpan skor dan ambil peringkat
├── config/
│   └── Database.php      # Koneksi PDO ke MySQL
├── includes/
│   └── auth.php          # Sesi, pembatas halaman, dan escape HTML
├── database.sql          # Skema database
├── index.php             # Beranda
├── register.php          # Halaman daftar
├── login.php             # Halaman masuk
├── logout.php            # Keluar akun
├── game.php              # Halaman permainan
├── leaderboard.php       # Papan peringkat
└── save_score.php        # Endpoint penyimpan skor (JSON)
```

## 🗄️ Rancangan Database

```mermaid
erDiagram
    users ||--o{ scores : "memiliki"
    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password
        timestamp created_at
    }
    scores {
        int id PK
        int user_id FK
        enum difficulty
        int score
        int moves
        int duration_seconds
        timestamp played_at
    }
```

Kolom `difficulty` hanya menerima `easy`, `medium`, atau `hard`. Skor ikut terhapus otomatis jika akun pemainnya dihapus.

## 🔒 Keamanan

- Password disimpan dengan `password_hash` dan diperiksa dengan `password_verify`.
- Semua query memakai *prepared statement* PDO, sehingga aman dari SQL injection.
- Keluaran ke halaman web di-*escape* dengan `htmlspecialchars` untuk mencegah XSS.
- Endpoint `save_score.php` hanya menerima pemain yang sudah masuk dan memeriksa rentang nilai skor, langkah, serta durasi.

> ⚠️ Proyek ini dibuat untuk pembelajaran. Skor dihitung di sisi browser sehingga masih bisa dimanipulasi oleh pengguna yang paham teknis. Sebelum dipasang di server publik, tambahkan perlindungan CSRF, pembatasan jumlah permintaan, validasi skor di server, dan HTTPS.

## 🧭 Rencana Pengembangan

- [x] Akun pemain dan login
- [x] Tiga tingkat kesulitan
- [x] Papan peringkat per tingkat kesulitan
- [x] Musik latar
- [ ] Perlindungan CSRF
- [ ] Validasi skor di sisi server
- [ ] Halaman profil dan riwayat permainan
- [ ] Tema kartu tambahan
- [ ] Mode dua pemain

## 🤝 Kontribusi

Ide dan perbaikan sangat diterima. Buka *issue* untuk melaporkan masalah atau mengusulkan fitur, atau ajukan *pull request* langsung. Kalau game ini membantu, jangan lupa beri ⭐ pada repository ini.

---

<div align="center">

Dibuat dengan ☕ oleh [Rafiffirmansyah-251131007](https://github.com/Rafiffirmansyah-251131007)

</div>
