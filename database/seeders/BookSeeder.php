<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Genre;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada genre dulu
        $genres = Genre::all();
        if ($genres->isEmpty()) {
            Genre::create(['name' => 'Fiction']);
            Genre::create(['name' => 'Non-Fiction']);
            Genre::create(['name' => 'Romance']);
            Genre::create(['name' => 'Mystery']);
            Genre::create(['name' => 'Science']);
            $genres = Genre::all();
        }

        // Data buku dengan gambar yang ada di folder images
        $books = [
            [
                'title' => 'Belajar Laravel untuk Pemula',
                'summary' => 'Panduan lengkap belajar framework Laravel dari dasar hingga mahir. Cocok untuk pemula yang ingin menguasai web development dengan PHP.',
                'image' => '1750152766.jpg',
                'stok' => 15,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'Mastering JavaScript ES6+',
                'summary' => 'Pelajari fitur-fitur terbaru JavaScript ES6+ dengan contoh praktis dan implementasi real-world projects.',
                'image' => '1750153093.jpg',
                'stok' => 12,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'Database Design Fundamentals',
                'summary' => 'Panduan komprehensif tentang desain database yang efisien, normalisasi, dan best practices dalam pengembangan sistem.',
                'image' => '1750170602.jpg',
                'stok' => 8,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'Clean Code Principles',
                'summary' => 'Belajar menulis kode yang bersih, mudah dipahami, dan maintainable. Essential untuk setiap programmer profesional.',
                'image' => '1750173814.jpg',
                'stok' => 20,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'Web Security Essentials',
                'summary' => 'Pelajari teknik-teknik keamanan web untuk melindungi aplikasi dari berbagai ancaman cyber dan vulnerability.',
                'image' => '1750173898.jpg',
                'stok' => 10,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'React.js Complete Guide',
                'summary' => 'Tutorial lengkap React.js dari konsep dasar hingga advanced patterns. Termasuk hooks, context, dan state management.',
                'image' => '1750232732.jpg',
                'stok' => 18,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'Python Data Science',
                'summary' => 'Analisis data menggunakan Python dengan pandas, numpy, dan matplotlib. Perfect untuk data scientist pemula.',
                'image' => '1750244370.jpg',
                'stok' => 14,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'Mobile App Development',
                'summary' => 'Panduan pengembangan aplikasi mobile dengan React Native dan Flutter. Cross-platform development made easy.',
                'image' => '1750326902.jpg',
                'stok' => 16,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'API Design Best Practices',
                'summary' => 'Desain REST API yang scalable dan maintainable. Termasuk authentication, documentation, dan versioning.',
                'image' => '1750327134.png',
                'stok' => 11,
                'genre_id' => $genres->random()->id,
            ],
            [
                'title' => 'DevOps Automation',
                'summary' => 'Otomatisasi deployment dan CI/CD dengan Docker, Kubernetes, dan cloud platforms modern.',
                'image' => '1750327256.jpg',
                'stok' => 13,
                'genre_id' => $genres->random()->id,
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                $book
            );
        }
    }
}