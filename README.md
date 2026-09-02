# The Pala Ubud Resort — Microsite Bahasa Mandarin (`/cn/`)

Microsite berbahasa Mandarin untuk The Pala Ubud Resort, ditujukan untuk wisatawan dari Tiongkok daratan. Dibangun sebagai situs PHP statis yang berdiri di dalam folder `/cn/` pada situs utama `thepalaubudresort.com`.

Dokumen ini adalah catatan serah-terima. Tujuannya supaya siapa pun yang melanjutkan bisa langsung paham struktur, konvensi, dan alasan di balik keputusan teknis yang diambil.

---

## 1. Status Proyek

Per September 2026, pengembangan dihentikan. Kondisi terakhir:

- Semua halaman utama sudah selesai secara substansial: halaman detail villa, dining, weddings, experiences, dan contact.
- Belum ada konfigurasi SMTP. Form kontak masih memakai fungsi `mail()` bawaan PHP.
- Belum dilakukan pengujian menyeluruh dari jaringan Tiongkok daratan.

Daftar pekerjaan yang tersisa ada di bagian 7.

---

## 2. Prasyarat

- PHP `minimal 8 ke atas`
- Akses ke document root situs utama (microsite ini mengandalkan `$_SERVER['DOCUMENT_ROOT']`)
- Tidak ada dependensi Composer, npm, atau build step. Kode diedit langsung lalu di-deploy.

---

## 3. Struktur Folder

```
/cn/
├── config.php          # konfigurasi global + definisi helper (TPR_ROOT, tpr_url, tpr_file, tpr_asset)
├── header.php          # markup header dan navigasi saja
├── footer.php          # markup footer saja
├── css/
│   └── style.css       # SELURUH CSS situs ada di file ini
├── js/
├── assets/
│   ├── images/
│   └── videos/         # TIDAK ikut di dalam repo, lihat bagian 6
├── index.php
├── experiences.php
├── dining.php
├── weddings.php
├── contact.php
└── ...                 # halaman detail villa
```

---

## 4. Konvensi Kode

Bagian ini yang paling penting untuk diikuti. Konvensinya konsisten di seluruh halaman, jadi mohon jangan dicampur dengan pola lain.

### Anatomi sebuah halaman

Setiap file halaman berdiri sendiri. Halaman membuka dengan memuat config, menetapkan status navigasi aktif, lalu menulis dokumen HTML-nya sendiri:

```php
<?php
require $_SERVER['DOCUMENT_ROOT'] . '/cn/config.php';
$tpr_active = 'experiences';
?>
<!doctype html>
<html lang="zh-CN">
<head>
   ...
</head>
<body>
   <?php require TPR_ROOT . '/header.php'; ?>

   <!-- isi halaman -->

   <?php require TPR_ROOT . '/footer.php'; ?>
</body>
</html>
```

Perlu dicatat: `header.php` dan `footer.php` hanya berisi markup header dan footer. Keduanya tidak membuka atau menutup tag `<html>`, `<head>`, maupun `<body>`. Setiap halaman bertanggung jawab atas dokumen HTML-nya sendiri, termasuk `<title>` dan meta tag.

### Helper URL dan file

Tiga helper dengan peran yang berbeda. Jangan tertukar:

| Helper | Untuk apa | Contoh |
|---|---|---|
| `tpr_url()` | Tautan antar halaman | `tpr_url('experiences')` |
| `tpr_file()` | Gambar dan media | `tpr_file('assets/images/villa-1.jpg')` |
| `tpr_asset()` | CSS dan JS saja | `tpr_asset('css/style.css')` |

`tpr_url()` ditulis **tanpa trailing slash**. Tulis `tpr_url('experiences')`, bukan `tpr_url('experiences/')`.

`tpr_asset()` khusus untuk css dan js. Untuk gambar dan video gunakan `tpr_file()`, meskipun keduanya sama-sama berada di bawah `assets/`.

### CSS

- Seluruh CSS berada di satu file: `css/style.css`. Tidak ada stylesheet per halaman. Kalau menambah halaman baru, tambahkan style-nya di file yang sama.
- Semua class memakai prefiks `pala-`. Contoh: `pala-hero`, `pala-villa-card`, `pala-nav-item`.

### Format penulisan

- Indentasi **3 spasi**, bukan tab dan bukan 4 spasi.

### Tombol booking

Semua CTA booking dibuat sebagai tautan `mailto:` ke **enquiry@thepalaubudresort.com**. Bukan form, bukan integrasi booking engine. Ini disengaja.

---

## 5. Keputusan Arsitektur Khusus Pasar Tiongkok

Beberapa hal di situs ini terlihat tidak lazim jika dibandingkan situs utama. Semuanya disengaja karena kondisi jaringan di Tiongkok daratan. **Mohon jangan "diperbaiki" tanpa memahami konteksnya.**

**Tanpa CDN pihak ketiga.** Semua aset di-host sendiri. Tidak ada Google Fonts, tidak ada jQuery dari CDN, tidak ada bootstrap dari jsDelivr. Layanan-layanan tersebut diblokir atau sangat lambat diakses dari Tiongkok daratan, dan satu saja request yang menggantung bisa membuat halaman terasa rusak.

**Amap, bukan Google Maps.** Google Maps tidak dapat diakses dari Tiongkok daratan. Peta memakai Amap (高德地图).

**Video disiapkan untuk Bilibili.** Struktur embed video dibuat agar siap diarahkan ke Bilibili. YouTube tidak dapat diakses di sana.

**Form mail PHP, bukan reCAPTCHA.** reCAPTCHA berjalan di atas infrastruktur Google sehingga tidak dapat diandalkan di Tiongkok daratan. Form kontak diproses langsung oleh PHP di sisi server. Konsekuensinya, perlindungan terhadap spam masih minim. Lihat bagian 7.

---

## 6. Catatan Penting: Aset yang Tidak Ada di Repo

`.gitignore` mengecualikan beberapa hal berikut:

```
assets/videos/
.DS_Store
Thumbs.db
*.mov
*.bak
*.sh
```

Dua di antaranya berdampak langsung pada serah-terima:

**Folder `assets/videos/` tidak ada di dalam repo.** File video berukuran besar sehingga sengaja tidak di-commit. Kalau hanya melakukan clone dari repo, embed video akan tampak rusak. File-file video harus diserahkan secara terpisah, misalnya melalui Google Drive atau media penyimpanan lain.

> Status serah-terima file video: `[isi — sudah diserahkan ke siapa / lewat apa]`

**Script `*.sh` tidak ada di dalam repo.** Kalau ada script deploy atau sync, script tersebut tidak ikut ter-commit dan perlu diserahkan terpisah atau ditulis ulang.

---

## 7. Pekerjaan yang Tersisa

- [ ] **Konfigurasi SMTP.** Form kontak masih memakai `mail()` bawaan PHP, yang sering masuk ke folder spam. Perlu diarahkan ke SMTP yang benar. Perlu diingat, layanan seperti SendGrid atau Mailgun bisa jadi tidak andal jika diakses dari Tiongkok daratan, jadi sebaiknya diuji dulu.
- [ ] **Proteksi spam pada form kontak.** Karena reCAPTCHA tidak dipakai, pertimbangkan honeypot field atau rate limiting sederhana di sisi server.
- [ ] **Pengujian dari jaringan Tiongkok daratan.** Situs belum pernah diuji langsung dari sana. Idealnya diverifikasi memakai layanan seperti pengujian kecepatan lintas wilayah, atau minta bantuan rekan yang berada di sana.
- [ ] **Video Bilibili.** Struktur embed sudah siap, tetapi `[isi — apakah channel Bilibili sudah dibuat dan video sudah diunggah?]`
- [ ] `[isi item lain yang kamu ingat]`

---

## 8. Deployment

`[isi — bagian ini perlu diisi sesuai cara deploy yang sebenarnya, misalnya:]`

- Metode: `[FTP / SFTP / cPanel File Manager / git pull di server]`
- Host: `[nama hosting provider]`
- Path di server: `[misalnya /public_html/cn/]`
- Akses panel hosting dipegang oleh: `[nama / departemen]`

Karena tidak ada build step, deploy berarti menyalin file apa adanya ke server.

---

## 9. Akses dan Kredensial

Tidak ada kredensial apa pun yang tersimpan di dalam repositori ini. Belum ada konfigurasi SMTP, sehingga tidak ada password yang pernah ter-commit ke dalam git history.

Yang perlu dipastikan kantor sudah memegang:

- [ ] Akses panel hosting dan FTP/SFTP
- [ ] Akses DNS domain
- [ ] Kunci API Amap (jika memakai kunci berjenis terdaftar)
- [ ] Akun Bilibili, jika sudah dibuat
- [ ] Akses ke mailbox enquiry@thepalaubudresort.com

---

## 10. Serah-Terima

Dikerjakan oleh Dewa Gede Agung Ari Septiyadi hingga September 2026. Repositori dipindahkan dari akun GitHub pribadi ke akun/organisasi GitHub perusahaan pada `02 September 2026`.

Kalau ada yang perlu ditanyakan mengenai kode ini, silakan hubungi `WA - 081804110492 Email : dewa.g.ari28@gmail.com`.