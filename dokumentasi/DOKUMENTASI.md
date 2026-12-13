# Dokumentasi TemuBarang Kampus
**Masalah:** informasi barang hilang/temuan di kampus tersebar di grup chat dan mudah tenggelam.
**Tujuan:** menyediakan satu tempat pencatatan yang mudah dicari. **Pengguna:** mahasiswa dan petugas kampus.

**Fitur:** halaman utama, daftar data, tambah, ubah, hapus dengan konfirmasi, validasi, pesan berhasil, pencarian dan filter, tampilan responsif.

## Struktur tabel `barang`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| nama_barang | VARCHAR(100) | Wajib |
| lokasi | VARCHAR(100) | Wajib |
| tanggal | DATE | Wajib |
| deskripsi | TEXT | Wajib |
| status | ENUM | Hilang, Ditemukan, Dikembalikan |

## Alur MVC (contoh tambah data)
1. URL `barang/tambah` memanggil method `tambah()` di controller `Barang`.
2. Saat form dikirim (POST), `valid()` memeriksa isian.
3. Jika lolos, `Barang_model->tambah()` menyimpan ke MySQL.
4. Controller menyimpan pesan flashdata lalu redirect ke daftar.
5. View `barang/daftar` menampilkan pesan dan data.

## Tangkapan layar
![Halaman utama](1_utama.png)
![Daftar (Read)](2_daftar.png)
![Tambah dan validasi](3_validasi.png)
![Berhasil tambah (Create)](4_tambah.png)
![Ubah (Update)](5_ubah.png)
![Hapus (Delete)](6_hapus.png)

Konfirmasi hapus memakai dialog bawaan browser.
