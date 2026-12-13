# TemuBarang Kampus (CodeIgniter 3, Bootstrap 5, MySQL)

## Instalasi (XAMPP)
1. Ekstrak folder proyek ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin, menu **Import**, pilih `database/db_barang_hilang.sql`.
4. Jika user/password MySQL berbeda, ubah `application/config/database.php` (default: `root`, tanpa password).
5. Buka `http://localhost/NAMA_FOLDER/`.

Kebutuhan: PHP 7.4 ke atas, ekstensi mysqli.

## Bantuan dan sumber
- Kode aplikasi (controller, model, view, SQL, dokumentasi) dibuat dengan bantuan AI: Claude (Anthropic).
- CodeIgniter 3 (MIT), cabang 3.1-stable: https://github.com/bcit-ci/CodeIgniter
- Bootstrap 5.3.3 (MIT): https://getbootstrap.com
