<?php

namespace Database\Seeders;

use App\Models\Katalog;
use Illuminate\Database\Seeder;

class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Clean Lines',         'Potongan fade yang bersih dan rapi.',     'images/galeri-1-desktop.jpg', 1],
            ['Texture Study',       'Tekstur rambut yang hidup dan natural.',  'images/galeri-2-desktop.jpg', 2],
            ['The Finishing Touch', 'Sentuhan akhir oleh barber kami.',        'images/galeri-3-desktop.jpg', 3],
        ];

        foreach ($data as [$judul, $deskripsi, $foto, $urutan]) {
            Katalog::updateOrCreate(
                ['foto' => $foto],
                ['judul' => $judul, 'deskripsi' => $deskripsi, 'urutan' => $urutan, 'aktif' => true]
            );
        }
    }
}