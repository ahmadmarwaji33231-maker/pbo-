<?php
// LAB 1 — Gaya prosedural vs OOP
// Spesifikasi: class Buku dengan constructor(string $judul, string $penulis, int $tahun)
//              dan method info(): string yang memuat judul & tahun.

// 1) Versi prosedural
$buku = [
    ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
    ['judul' => 'Seporsi Mie Ayam Sebelum Mati', 'penulis' => 'Brian Khrisna', 'tahun' => 2025],
  ['judul' => 'Negeri Para Bedebah', 'penulis' => 'Tere Liye', 'tahun' => 2012],
    // TODO: tambahkan 2 buku lagi (done)
];
foreach ($buku as $b) {
    echo "{$b['judul']} - {$b['penulis']} ({$b['tahun']})\n";
}

// 2) Versi OOP
class Buku
{
    public string $judul;
    public string $penulis;
    public int $tahun;
    public function __construct(string $judul, string $penulis, int $tahun)
    // TODO: properti, constructor, dan method info()
    {
      $this->judul = $judul;
      $this->penulis = $penulis;
      $this->tahun = $tahun;
  
    }
      public function info(): string
  {
    return "{$this->judul} - {$this->penulis} ({$this->tahun})";
  }
}

// TODO: buat 3 object Buku lalu tampilkan info()-nya
$daftarBuku = [
  new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
  new Buku('Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 2025),
  new Buku('Negeri Para Bedebah', 'Tere Liye', 2012),
];

foreach ($daftarBuku as $item) {
  echo $item->info() . "\n";
}

