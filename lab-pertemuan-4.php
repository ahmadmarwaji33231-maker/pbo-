<?php
declare(strict_types=1);
// LAB 4 — Static, const, fitur PHP 8
// Spesifikasi:
//  - Mahasiswa(public readonly string $nim, public string $nama)  (constructor promotion)
//      const BATAS_SKS = 24
//      static getJumlah(): int  -> jumlah object Mahasiswa yang pernah dibuat
//  - enum Semester: string { Ganjil = 'ganjil', Genap = 'genap' }
//  - enum Predikat dengan method label(): string

class Mahasiswa
{
    public const BATAS_SKS = 24;
    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }
}

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

enum Predikat: string
{
    case CumLaude = 'cum_laude';
    case SangatMemuaskan = 'sangat_memuaskan';
    case Memuaskan = 'memuaskan';

    public function label(): string
    {
        return match ($this) {
            self::CumLaude => 'Cum Laude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }
}

// --- Contoh Pengujian ---
$m1 = new Mahasiswa('2301001', 'Andi');
$m2 = new Mahasiswa('2301002', 'Budi');

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";
echo "Jumlah Mahasiswa: " . Mahasiswa::getJumlah() . "\n";
echo "Semester: " . Semester::from('ganjil')->value . "\n";
echo "Predikat: " . Predikat::CumLaude->label() . "\n";



// TODO: enum Semester dan enum Predikat
