<?php

namespace Database\Seeders;

use App\Models\PpidPage;
use Illuminate\Database\Seeder;

class PpidPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Memakai firstOrCreate supaya aman dijalankan berkali-kali:
     * kalau halaman sudah ada (dan mungkin sudah diedit admin), isinya tidak ditimpa.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug'    => 'profil',
                'title'   => 'Profil PPID',
                'content' => '<p>Konten Profil PPID belum diisi. Silakan edit lewat panel admin.</p>',
            ],
            [
                'slug'    => 'visi-misi',
                'title'   => 'Visi Misi PPID',
                'content' => '<p>Konten Visi Misi PPID belum diisi. Silakan edit lewat panel admin.</p>',
            ],
        ];

        foreach ($pages as $page) {
            PpidPage::firstOrCreate(
                ['slug' => $page['slug']],
                ['title' => $page['title'], 'content' => $page['content']]
            );
        }
    }
}