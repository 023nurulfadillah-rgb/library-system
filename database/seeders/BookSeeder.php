<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'judul' => 'Pemrograman PHP',
                'penulis' => 'Raka Pramudya',
                'tahun_terbit' => 2022,
                'stok' => 10,
                'kategori' => 'Pemrograman',
            ],
            [
                'judul' => 'Laravel untuk Pemula',
                'penulis' => 'Salsabila Anindya',
                'tahun_terbit' => 2019,
                'stok' => 7,
                'kategori' => 'Pemrograman',
            ],
            [
                'judul' => 'Basis Data',
                'penulis' => 'Fajar Wicaksono',
                'tahun_terbit' => 2020,
                'stok' => 5,
                'kategori' => 'Basis Data',
            ],
            [
                'judul' => 'Algoritma dan Pemrograman',
                'penulis' => 'Meilani Kartika',
                'tahun_terbit' => 2021,
                'stok' => 8,
                'kategori' => 'Pemrograman',
            ],
            [
                'judul' => 'Pemrograman Berorientasi Objek',
                'penulis' => 'Meilani Kartika',
                'tahun_terbit' => 2024,
                'stok' => 4,
                'kategori' => 'Pemrograman',
            ],
        ];

        foreach ($books as $book) {
            $categoryId = Category::where(
                'nama',
                $book['kategori']
            )->value('id');

            Book::updateOrCreate(
                ['judul' => $book['judul']],
                [
                    'penulis' => $book['penulis'],
                    'tahun_terbit' => $book['tahun_terbit'],
                    'stok' => $book['stok'],
                    'category_id' => $categoryId,
                ]
            );
        }
    }
}
