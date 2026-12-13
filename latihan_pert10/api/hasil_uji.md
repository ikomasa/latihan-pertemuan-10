# Hasil Pengujian

Kolom hasil aktual diisi setelah diuji di komputer sendiri.

| Skenario | Hasil diharapkan | Hasil aktual |
|---|---|---|
| 01 Login admin | 200 | |
| 02 Login viewer | 200 | |
| 03 Tambah buku uji | 201 | |
| 04 Ambil semua buku | 200 | |
| 05 Ambil buku uji | 200 | |
| 06 ID tidak ada | 404 | |
| 07 GET tanpa API key | 401 | |
| 08 Tambah tanpa judul | 400 | |
| 09 Tahun salah | 422 | |
| 10 Ubah buku uji | 200 | |
| 11 Viewer menghapus | 403 | |
| 12 Hapus buku uji | 200 | |
| 13 Method PATCH | 405 | |
| Token lewat 1 jam | 401 | |

## cURL (Git Bash)

```bash
curl -i http://localhost/perpustakaan/api/buku.php -H "X-API-Key: abc123"
curl -i "http://localhost/perpustakaan/api/buku.php?id=999999" -H "X-API-Key: abc123"
curl -i http://localhost/perpustakaan/api/buku.php
```
