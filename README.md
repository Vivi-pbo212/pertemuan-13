# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

## Identitas Mahasiswa
* **Nama:** Novy Astoty
* **NIM:** 24.24.032569
* **Kelas:** B (Online)
* **Program Studi:** Pendidikan Teknologi Informasi
* **Fakultas:** Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi
* **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Pelanggaran SOLID & Code Smell

| No | Masalah / Code Smell | Prinsip Terkait | Perbaikan (Refactor) |
| :--- | :--- | :--- | :--- |
| 1 | Percabangan `if / elseif` berdasarkan string `'pelajar'` dan `'member'` di dalam `Kasir::bayar()` memaksa method diubah setiap ada jenis diskon baru. | **OCP** (*Open/Closed Principle*) | Mengekstrak aturan diskon ke class terpisah (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`) yang mengimplementasikan interface `Diskon`. |
| 2 | `Kasir::bayar()` bergantung langsung pada logika kondisi tipe diskon alih-alih bergantung pada abstraksi. | **DIP** (*Dependency Inversion Principle*) | Mengubah signature menjadi `Kasir::bayar(float $total, Diskon $diskon): float` sehingga bergantung pada interface `Diskon`. |
| 3 | Perhitungan diskon dan proses transaksi kasir tercampur dalam satu method/class, menyulitkan perubahan rumus diskon secara mandiri. | **SRP** (*Single Responsibility Principle*) | Memisahkan tanggung jawab perhitungan diskon ke masing-masing class strategi diskon dan menjaga `Kasir` tetap fokus pada proses pembayaran. |
| 4 | Potongan tetap `$total - 5000` pada diskon member dapat menghasilkan nilai negatif jika `$total` kurang dari `5000`. | **LSP** (*Liskov Substitution Principle*) & **Clean Code** | Menggunakan `max(0.0, $total - self::POTONGAN)` agar perilaku pengembalian nilai tetap aman dan konsisten. |
| 5 | *Magic number* (`0.9` dan `5000`) serta *string literal* (`'pelajar'`, `'member'`) tersebar tanpa penjelasan makna bisnis yang jelas. | **Clean Code** (*Readability & Maintainability*) | Mengganti menjadi class/konstanta yang deskriptif (`DiskonPelajar`, `DiskonMember`, `POTONGAN`) dan tipe data yang jelas. |
| 6 | Instansiasi dependensi secara langsung di dalam service menyulitkan penggantian implementasi atau pengujian unit. | **DIP** & **Dependency Injection** | Menyuntikkan `Kasir` dan `Diskon` melalui constructor pada `LayananPesananToko`. |

## Penerapan Dependency Injection pada Service
Pada class `LayananPesananToko` (`src/Services/LayananPesananToko.php`), objek `Kasir` dan `Diskon` disuntikkan melalui constructor (*Constructor Injection*). Dengan cara ini, perilaku diskon maupun layanan kasir dapat diganti tanpa mengubah kode internal `LayananPesananToko`.
