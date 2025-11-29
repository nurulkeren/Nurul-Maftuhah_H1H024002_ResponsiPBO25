[DATA DIRI]
| Keterangan       | Isi            |
| ---------------- | -------------- |
| Nama Lengkap     | Nurul Maftuhah |
| NIM              | H1H024002      |
| Shift Awal       | C              |
| Shift Akhir      | A              |

[PENJELASAN SINGKAT KODE DAN APLIKASI]
# Aplikasi ini dibuat untuk mensimulasikan proses latihan Pokemon. Pada program ini saya memakai Pokemon Spearow sebagai contoh. Aplikasi terdiri  dari tiga bagian utama, yaitu class Pokemon, halaman latihan, dan halaman riwayat latihan.

# Class Pokemon berisi data dasar Pokemon seperti nama, level, dan HP. Class FlyingPokemon adalah turunan dari Pokemon yang mewakili tipe Flying. Di bagian ini terdapat aturan bagaimana Pokemon tipe Flying berkembang saat latihan, termasuk efek perbedaan jenis latihan dan intensitas. Selain itu, class ini juga menyediakan jurus spesial yang akan muncul setelah latihan.

# Class TrainingSession bertugas menyimpan riwayat latihan ke dalam file JSON. Setiap latihan yang dilakukan akan dicatat ke dalam file training_history.json agar bisa dilihat kembali di halaman riwayat.

# Aplikasi memiliki tiga halaman. Halaman index.php sebagai menu utama, halaman train.php untuk menjalankan latihan, dan halaman history.php untuk menampilkan daftar riwayat latihan yang sudah tersimpan. Pada halaman latihan, pengguna memilih jenis latihan dan intensitas, lalu program akan menampilkan perubahan level, perubahan HP, dan jurus spesial milik Spearow.

[CARA MENJALANKAN APLIKASI]
1. Pastikan di laptop sudah terpasang PHP.
2. Download atau salin project ini ke komputer.
3. Buka terminal atau command prompt, lalu masuk ke folder project: cd nama-folder-project
4. Jalankan server PHP menggunakan perintah: php -S localhost:8000
5. Setelah server aktif, buka browser dan masuk ke alamat: http://localhost:8000/public/index.php
6. Di halaman utama, bisa mulai latihan atau melihat riwayat latihan.
7. Setiap latihan yang dilakukan akan disimpan otomatis ke file history/training_history.json.


![Demo Aplikasi](public/demo(2).gif)
