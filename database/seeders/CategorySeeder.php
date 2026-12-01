<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Seed the default campus IT helpdesk categories.
     */
    public function run(): void
    {
        $names = [
            'Jaringan',
            'Akun',
            'Aplikasi',
            'Perangkat Keras',
            'Fasilitas Kelas',
            'Lainnya',
        ];

        foreach ($names as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ],
            );
        }
    }
}
