<?php

namespace Database\Seeders;

use App\Models\BodySystem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BodySystemSeeder extends Seeder
{
    public function run(): void
    {
        $systems = [
            'Nervous System',
            'Skeletal System',
            'Muscular System',
            'Cardiovascular System',
            'Respiratory System',
            'Digestive System',
            'Urinary System',
            'Endocrine System',
            'Lymphatic System',
            'Integumentary System',
            'Reproductive System',
            'Immune System',
        ];

        foreach ($systems as $name) {
            BodySystem::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }
    }
}
