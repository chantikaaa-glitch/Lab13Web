# Lab10Web — Modul Daftar Artikel Berbasis AJAX

Implementasi halaman daftar artikel secara asinkron (AJAX) menggunakan **PHP (MySQLi)** sebagai JSON API endpoint dan **JavaScript (Fetch API)** di frontend dengan fitur *live search* (*debounce*) serta *pagination*.

## Fitur Utama
- **JSON API Endpoint (`api/artikel-list.php`):** Mengembalikan data artikel dalam format JSON (`application/json; charset=utf-8`) menggunakan *Prepared Statement* (`mysqli`) untuk mencegah SQL Injection.
- **Live Search + Debounce:** Pencarian judul artikel dengan jeda *debounce* **350 ms** agar tidak membebani server.
- **Pagination:** Pembagian data menggunakan SQL `LIMIT` dan `OFFSET` (10 data per halaman). Tombol navigasi otomatis disembunyikan jika hasil hanya 1 halaman.
- **Render Aman (Anti-XSS):** Menampilkan data API ke DOM menggunakan `createElement()` dan `textContent`.

## Struktur File Utama
```text
Lab10Web/
├── api/
│   └── artikel-list.php
├── assets/
│   └── js/
│       └── artikel-list.js
├── lab10_php_oop/
│   └── module/
│       └── artikel/
│           └── index.php
└── README.md