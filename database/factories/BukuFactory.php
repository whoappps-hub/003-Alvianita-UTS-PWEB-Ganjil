<?php

namespace Database\Factories;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    protected $model = Buku::class;

    public function definition(): array
    {
        $kategori = [
            'Dongeng',
            'Pendidikan',
            'Sains',
            'Komik'
        ];

        return [
            'judul_buku' => fake()->sentence(2),
            'penulis' => fake()->name(),
            'kategori' => $kategori[array_rand($kategori)],
            'tahun_terbit' => rand(2018, 2025),
            'status' => rand(0,1)
                ? 'Tersedia'
                : 'Dipinjam',
        ];
    }
}