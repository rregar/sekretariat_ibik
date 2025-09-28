<?php

namespace App\Helpers;

class UnitHelper
{
    public static function getKodeUnit(string $userName): string
    {
        return match ($userName) {
            'Rektor' => 'REKTOR',
            'Wakil Rektor I' => 'WAREK1',
            'Wakil Rektor II' => 'WAREK2',
            'Wakil Rektor III' => 'WAREK3',

            'Dekan Fakultas Bisnis' => 'FEB',
            'Dekan Fakultas Pariwisata & Informatika' => 'SITIPAR',
            'Dekan Fakultas Vokasi' => 'VOKASI',
            'Dekan Fakultas Magister' => 'MAGISTER',

            'Ketua Prodi S1 Akuntansi' => 'S1AK',
            'Ketua Prodi S1 Manajemen' => 'S1MNJ',
            'Ketua Prodi S1 Biokewirausahaan' => 'S1BIO',
            'Ketua Prodi S1 Teknologi Informasi' => 'S1TI',
            'Ketua Prodi S1 Sistem Informasi' => 'S1SI',
            'Ketua Prodi S1 Pariwisata' => 'S1PAR',

            'Ketua Prodi Sarjana Terapan Akuntansi Bisnis Digital' => 'D4ABD',
            'Ketua Prodi Sarjana Terapan Perbankan & Keuangan Digital' => 'D4PKD',
            'Ketua Prodi Sarjana Terapan Bisnis Digital' => 'D4BD',

            'Ketua Prodi S2 Akuntansi' => 'S2AK',
            'Ketua Prodi S2 Manajemen' => 'S2MNJ',

            'BAUM' => 'BAUM',
            'Manajemen Asset' => 'ASSET',
            'HRD' => 'HRD',
            'Marketing' => 'MARKETING',
            'IT' => 'IT',
            'BAAK' => 'BAAK',
            'BAPSI' => 'BAPSI',
            'Keuangan' => 'KEU',
            'LPPM' => 'LPPM',
            'Perpustakaan' => 'PERPUS',
            'CDC' => 'CDC',
            'Pojok BEI' => 'BEI',
            'PPM' => 'PPM',
            'PPA' => 'PPA',
            'BPM' => 'BPM',
            'Himpunan Mahasiswa' => 'HIMA',

            'Laboratorium Akuntansi' => 'LABAK',
            'Laboratorium Komputer' => 'LABKOM',
            'Laboratorium Bahasa' => 'LABBHS',
            'Laboratorium Bank Mini' => 'LABBANK',

            'KEC' => 'KEC',
            'Harpas' => 'HARPAS',
            'Mapala' => 'MAPALA',
            'Marcomm' => 'MARCOMM',
            'Hipmi' => 'HIPMI',
            'KAC' => 'KAC',
            'CMC' => 'CMC',
            'KBMKK' => 'KBMKK',
            'Futsal' => 'FUTSAL',
            'Formi' => 'FORMI',
            'KCM' => 'KCM',
            'KMBK' => 'KMBK',
            'KMKK' => 'KMKK',
            'Esport' => 'ESPORT',

            default => 'LAINNYA',
        };
    }
}
