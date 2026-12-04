# TP10DPBO2526C2

Aplikasi web **manajemen inventaris game RPG** dengan arsitektur **MVVM (PHP Native)**, dibuat untuk Tugas Praktikum 10 mata kuliah Desain dan Pemrograman Berorientasi Objek (DPBO).

Pengguna dapat mengelola data **player**, **karakter**, **item**, **inventaris**, dan **isi inventaris** (item apa saja yang dibawa sebuah inventaris) lewat antarmuka web bertema RPG.

# janji
Saya Renaldy Heryana dengan NIM 2509867 mengerjakan TP10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Daftar Isi

- [Teknologi](#teknologi)
- [Struktur Folder](#struktur-folder)
- [Desain Database](#desain-database)
- [Arsitektur MVVM](#arsitektur-mvvm)
- [Fitur](#fitur)
- [Cara Menjalankan](#cara-menjalankan)
- [Daftar Rute](#daftar-rute)
- [Dokumentasi](#dokumentasi)
- [Author](#author)

## Teknologi

| Komponen | Keterangan |
|---|---|
| Bahasa | PHP Native (tanpa framework), minimal PHP 8.0 |
| Database | MariaDB / MySQL, diakses lewat PDO dengan prepared statement |
| Tampilan | HTML murni + CSS di `layout.html` |
| Pola arsitektur | MVVM |

## Struktur Folder

```
TP10DPBO2526C2/
├── Database/
│   └── db_rpg_game.sql          # dump database (struktur + data contoh)
├── Dokumentasi/
│   └── Dokumentasi.webm         # video demo program
├── Project/
│   ├── config/
│   │   └── database.php         # koneksi PDO ($pdo)
│   ├── Models/                  # akses database (class *Table) dan class entity
│   │   ├── Player.php, PlayerTable.php
│   │   ├── Karakter.php, KarakterTable.php
│   │   ├── Item.php, ItemTable.php
│   │   ├── Inventaris.php, InventarisTable.php
│   │   └── InventarisItem.php, InventarisItemTable.php
│   ├── ViewModels/              # penghubung Model dan View
│   │   ├── PlayerViewModel.php
│   │   ├── KarakterViewModel.php
│   │   ├── ItemViewModel.php
│   │   ├── InventarisViewModel.php
│   │   └── InventarisItemViewModel.php
│   ├── Views/                   # template HTML murni (tanpa tag PHP)
│   │   ├── layout.html
│   │   ├── *_list.html          # halaman daftar
│   │   └── *_form.html          # halaman tambah / edit
│   └── index.php                # router + perakitan object
└── README.md
```

## Desain Database

Database: **`db_rpg_game`** dengan 5 tabel.

| Tabel | Kolom | Keterangan |
|---|---|---|
| `karakter` | `id` (PK), `nama_karakter`, `kapasitas_inventori` | Kapasitas tidak boleh negatif (`CHECK >= 0`) |
| `player` | `id` (PK), `nama_player`, `id_karakter` (FK) | FK ke `karakter.id` |
| `item` | `id` (PK), `nama_item`, `deskripsi` | |
| `inventaris` | `id` (PK), `id_player` (FK), `nama_inventaris` | FK ke `player.id` |
| `inventaris_item` | `id` (PK, auto increment), `id_inventaris` (FK), `id_item` (FK) | Tabel penghubung many-to-many |

### Relasi (Primary Key - Foreign Key)

| Foreign Key | Merujuk ke | Aturan |
|---|---|---|
| `player.id_karakter` | `karakter.id` | `ON UPDATE CASCADE` |
| `inventaris.id_player` | `player.id` | `ON UPDATE CASCADE` |
| `inventaris_item.id_inventaris` | `inventaris.id` | `ON DELETE CASCADE`, `ON UPDATE CASCADE` |
| `inventaris_item.id_item` | `item.id` | `ON UPDATE CASCADE` |

Artinya:

- Satu **karakter** dapat dipakai oleh banyak **player** (one-to-many).
- Satu **player** dapat memiliki banyak **inventaris** (one-to-many).
- Satu **inventaris** dapat berisi banyak **item**, dan satu **item** dapat ada di banyak inventaris (many-to-many lewat `inventaris_item`).

### ERD

```mermaid
erDiagram
    KARAKTER ||--o{ PLAYER : "dipakai oleh"
    PLAYER ||--o{ INVENTARIS : "memiliki"
    INVENTARIS ||--o{ INVENTARIS_ITEM : "berisi"
    ITEM ||--o{ INVENTARIS_ITEM : "dimasukkan ke"

    KARAKTER {
        varchar id PK
        varchar nama_karakter
        int kapasitas_inventori
    }
    PLAYER {
        varchar id PK
        varchar nama_player
        varchar id_karakter FK
    }
    ITEM {
        varchar id PK
        varchar nama_item
        text deskripsi
    }
    INVENTARIS {
        varchar id PK
        varchar id_player FK
        varchar nama_inventaris
    }
    INVENTARIS_ITEM {
        bigint id PK
        varchar id_inventaris FK
        varchar id_item FK
    }
```

## Arsitektur MVVM

Alur data bersifat satu arah: **Model → ViewModel → View**. Model tidak mengenal View.

| Lapisan | Folder | Tugas |
|---|---|---|
| **Model** | `Models/` | Menjalankan query ke database lewat PDO prepared statement dan mengembalikan data berupa array. Tidak ada HTML di sini. |
| **ViewModel** | `ViewModels/` | Mengambil data dari Model, menyusun potongan HTML (baris tabel, opsi dropdown), lalu mengisi token ke template. Satu ViewModel boleh memakai beberapa Model, misalnya `PlayerViewModel` memakai `PlayerTable` dan `KarakterTable`. |
| **View** | `Views/` | Template `.html` murni tanpa tag `<?php ... ?>`. Data masuk lewat token `{{nama_token}}`. |
| **Router** | `index.php` | Membaca `entity` dan `action` dari URL, membuat object Model dan ViewModel, lalu memanggil method yang sesuai. |

### Data binding

1. ViewModel membaca file template dengan `file_get_contents()`.
2. Token seperti `{{form_title}}`, `{{nama_player}}`, dan `{{opsi_karakter}}` diganti dengan `str_replace()`.
3. Semua data dari pengguna disanitasi dengan `htmlspecialchars()` (lewat method `escape`) sebelum dicetak, untuk mencegah XSS.
4. Hasil konten disisipkan ke `layout.html` lewat token `{{content}}`.

### Dependency Injection

Object `PDO` dikirim ke Model lewat constructor, lalu Model dikirim ke ViewModel lewat constructor. Perakitannya dilakukan di `index.php`.

## Fitur

- **CRUD lengkap** (tambah, lihat, ubah, hapus) untuk kelima tabel.
- **Dropdown untuk kolom relasi.** Kolom foreign key dipilih lewat dropdown yang menampilkan nama (bukan ID), sehingga pengguna tidak perlu mengetik ID dan tidak bisa memasukkan ID yang tidak ada:
  - `player` memilih karakter
  - `inventaris` memilih player
  - `inventaris_item` memilih inventaris dan item
- **ID tidak ditampilkan saat mode edit** pada tabel yang ID-nya diisi manual (`player`, `karakter`, `item`, `inventaris`), karena ID adalah primary key dan tidak boleh berubah.
- **Konfirmasi sebelum menghapus** data.
- **Template HTML murni** dengan data binding lewat token `{{...}}`.
- **Tampilan bertema RPG** (satu `layout.html` dipakai semua halaman).

## Cara Menjalankan

### Kebutuhan

- PHP 8.0 atau lebih baru, dengan ekstensi `pdo_mysql`
- MariaDB 10.10 atau lebih baru (dump memakai collation `utf8mb4_uca1400_ai_ci`) atau MySQL yang kompatibel

### Langkah

1. **Clone repository** lalu masuk ke foldernya.

   ```bash
   git clone <url-repository>
   cd TP10DPBO2526C2
   ```

2. **Buat database dan impor struktur beserta data contoh.** File dump tidak berisi perintah `CREATE DATABASE`, jadi database dibuat dulu.

   ```bash
   mysql -u <username> -p -e "CREATE DATABASE db_rpg_game CHARACTER SET utf8mb4;"
   mysql -u <username> -p db_rpg_game < Database/db_rpg_game.sql
   ```

3. **Sesuaikan koneksi database** di `Project/config/database.php`: `$host`, `$database`, `$username`, dan `$password` sesuai pengaturan di komputermu.

4. **Jalankan server bawaan PHP** dari folder `Project`.

   ```bash
   cd Project
   php -S localhost:8000
   ```

5. **Buka di browser:** <http://localhost:8000>

### Urutan mengisi data

Karena ada foreign key, isi data induk lebih dulu:

1. `karakter`
2. `player` (butuh karakter)
3. `inventaris` (butuh player)
4. `item`
5. `inventaris_item` (butuh inventaris dan item)

## Daftar Rute

Semua halaman diakses lewat `index.php` dengan format:

```
index.php?entity=<entity>&action=<action>
```

| Parameter | Nilai |
|---|---|
| `entity` | `player`, `karakter`, `item`, `inventaris`, `inventaris_item` |
| `action` | `list`, `add`, `edit`, `save`, `update`, `delete` |

Nilai bawaan jika parameter kosong: `entity=player` dan `action=list`.

| Action | Fungsi | Parameter tambahan |
|---|---|---|
| `list` | Menampilkan daftar data | - |
| `add` | Menampilkan form tambah | - |
| `edit` | Menampilkan form ubah | `id` |
| `save` | Menyimpan data baru (POST) | - |
| `update` | Menyimpan perubahan (POST) | `id` |
| `delete` | Menghapus data | `id` |

Contoh: `index.php?entity=karakter&action=edit&id=K001`

## Dokumentasi

Video demo program: 

https://github.com/user-attachments/assets/e84463f3-44cb-4e79-8784-e26428546645

## Author

**Renaldy Heryana**
Tugas Praktikum 10 DPBO, kelas C2.
