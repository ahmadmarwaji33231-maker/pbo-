<?php
// LAB 6 — Abstraction & polymorphism
// Spesifikasi:
//  - abstract BangunDatar: abstract luas(): float, abstract keliling(): float
//  - Lingkaran(float $r), Persegi(float $sisi), PersegiPanjang(float $p, float $l)
//  - interface Notifikasi { kirim(string $pesan): string }
//      Email, WhatsApp, SMS implements Notifikasi
//  - function kirimSemua(array $notifikasi, string $pesan): array (hasil tiap kirim)

abstract class BangunDatar
{
    abstract public function luas(): float;
    abstract public function keliling(): float;
}

class Lingkaran extends BangunDatar
{
    public function __construct(private float $r) {}

    public function luas(): float
    {
        return M_PI * ($this->r ** 2);
    }

    public function keliling(): float
    {
        return 2 * M_PI * $this->r;
    }
}

class Persegi extends BangunDatar
{
    public function __construct(private float $sisi) {}

    public function luas(): float
    {
        return $this->sisi ** 2;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}

class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {}

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}

class Segitiga extends BangunDatar
{
    public function __construct(
        private float $alas,
        private float $tinggi,
        private float $sisiA,
        private float $sisiB,
        private float $sisiC
    ) {}

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}

interface Notifikasi
{
    public function kirim(string $pesan): string;
}

class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email terkirim: {$pesan}";
    }
}

class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "WhatsApp terkirim: {$pesan}";
    }
}

class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "SMS terkirim: {$pesan}";
    }
}

/**
 * @param Notifikasi[] $notifikasi
 * @return string[]
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];
    foreach ($notifikasi as $n) {
        if ($n instanceof Notifikasi) {
            $hasil[] = $n->kirim($pesan);
        }
    }
    return $hasil;
}

// --- Contoh Pengujian ---
$lingkaran = new Lingkaran(7);
$pp = new PersegiPanjang(3, 4);

echo sprintf("Lingkaran(7) -> Luas: %.2f, Keliling: %.2f\n", $lingkaran->luas(), $lingkaran->keliling());
echo sprintf("PersegiPanjang(3, 4) -> Luas: %.2f, Keliling: %.2f\n", $pp->luas(), $pp->keliling());

$saluran = [
    new Email(),
    new WhatsApp(),
    new SMS(),
];

$hasilKirim = kirimSemua($saluran, 'Jadwal praktikum PBO dimajukan!');
foreach ($hasilKirim as $h) {
    echo $h . "\n";
}
// TODO: class turunan, interface Notifikasi + implementasinya, fungsi kirimSemua()
