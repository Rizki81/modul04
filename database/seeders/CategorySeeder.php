<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
{
    Category::insert([
        [
            'nama_kategori' => 'Teknologi',
            'deskripsi' => 'Buku tentang komputer dan IT'
        ],
        [
            'nama_kategori' => 'Sains',
            'deskripsi' => 'Buku ilmu pengetahuan'
        ],
        [
            'nama_kategori' => 'Sastra',
            'deskripsi' => 'Buku novel dan karya tulis'
        ],
    ]);
}

}
