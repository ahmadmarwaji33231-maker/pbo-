<?php
// LAB 3 — Enkapsulasi
// Spesifikasi:
//  - Rekening(string $nomor, string $pemilik), properti PRIVATE $saldo = 0
//      setor(float $jumlah): bool   -> false jika jumlah <= 0
//      tarik(float $jumlah): bool   -> false jika jumlah > saldo
//      transfer(Rekening $tujuan, float $jumlah): bool
//      getSaldo(): float, getRiwayat(): array
//  - Siswa() dengan setNilai(int) (hanya 0–100) dan getNilai(): int

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }
        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: +{$jumlah}";
        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }
        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: -{$jumlah}";
        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }
        $this->saldo -= $jumlah;
        $tujuan->saldo += $jumlah;

        $this->riwayat[] = "Transfer ke {$tujuan->nomor}: -{$jumlah}";
        $tujuan->riwayat[] = "Transfer dari {$this->nomor}: +{$jumlah}";
        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }
}

class Siswa
{
    private string $nama = '';
    private int $nilai = 0;

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $namaBersih = trim($nama);
        if ($namaBersih === '') {
            echo "Nama tidak boleh kosong\n";
            return;
        }
        $this->nama = $namaBersih;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            echo "Nilai harus 0-100\n";
            return;
        }
        $this->nilai = $nilai;
    }
}

// --- Contoh Pengujian ---
$a = new Rekening('001', 'Andi');
$b = new Rekening('002', 'Budi');
$a->setor(100000);
$a->transfer($b, 30000);
echo "Saldo Andi: " . $a->getSaldo() . "\n";
echo "Saldo Budi: " . $b->getSaldo() . "\n";

$s = new Siswa();
$s->setNama('Andi');
$s->setNilai(85);
$s->setNilai(150); // ditolak
echo "Nilai Siswa: " . $s->getNilai() . "\n";

// Coba setelah selesai (hapus tanda komentar):
// $a = new Rekening('001', 'Andi');
// $a->setor(100000);
// echo $a->getSaldo();
