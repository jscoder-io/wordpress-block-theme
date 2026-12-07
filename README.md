# Aksara Global — Corporate WordPress Block Theme (FSE)

![Pratinjau Tema Aksara Global](./screenshot.png)

Tema WordPress Full Site Editing (FSE) korporat untuk **PT Aksara Global Tbk**.

## Fitur Utama
- **Full Site Editing (FSE)** dengan `theme.json` v3, Template Parts, dan 9 Block Patterns kustom.
- **11 Halaman Siap Pakai** mencakup seluruh tautan navigasi dan footer (`Beranda`, `Tentang Kami`, `Layanan`, `Portofolio`, `Wawasan`, `Hubungi Kami`, `Jajaran Direksi`, `Tata Kelola GCG`, `Karir`, `Kebijakan Privasi`, `Syarat & Ketentuan`).
- **Custom Post Types**: Layanan (`ag_service`), Portofolio (`ag_portfolio` + Taksonomi Sektor), dan Pesan/Konsultasi (`ag_inquiry`).
- **Interaktivitas Lengkap**:
  - Modal Konsultasi & Lamaran Karir terhubung ke WordPress REST API (`/wp-json/aksara/v1/consultation`) + tersimpan ke database & email notifikasi.
  - Generator **Company Profile PDF** otomatis (`/?ag_download_profile=1`) tanpa plugin eksternal.
  - Filter Sektor Portofolio secara real-time.
  - Language Switcher (`ID` / `EN`) dan Mobile Drawer Menu yang aksesibel.
- **Database Demo Importer**: One-Click Importer di menu *Tampilan → Impor Demo Aksara* serta file standar `demo-data/aksara-global-demo.xml`.

## Instalasi di WordPress
1. Buat file rilis `.zip` (lihat bagian Build di bawah) atau unduh dari tab **Releases** GitHub.
2. Masuk ke **WP Admin → Tampilan → Tema → Tambah Baru → Unggah Tema**.
3. Pilih `aksara-global-v1.0.0.zip`, klik **Instal Sekarang**, lalu **Aktifkan**.
4. Klik notifikasi **Impor Data Demo Sekarang** (atau buka **Tampilan → Impor Demo Aksara**) untuk mengisi seluruh halaman, CPT, dan artikel ke database.

## Membuat File Rilis `.zip` Secara Lokal

### macOS / Linux / Git Bash
```bash
chmod +x scripts/build-zip.sh
./scripts/build-zip.sh 1.0.0
```

### Windows PowerShell
```powershell
.\scripts\build-zip.ps1 -Version 1.0.0
```

File siap instalasi akan tersedia di: `dist/aksara-global-v1.0.0.zip`.

## Lisensi
GPL v2 atau lebih baru — lihat file [LICENSE](LICENSE).
