<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Type;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Crucero Premium',
            ],
            [
                'name' => 'Aventura & Naturaleza',            ],
            [
                'name' => 'Vuelo + Hotel',
            ],
            [
                'name' => 'Relax & Bienestar',
            ],
            [
                'name' => 'Safari Exclusivo',
            ],
        ];

        foreach ($types as $typeData) {
            Type::firstOrCreate(
                ['name' => $typeData['name']], 
            );
        }
    }
}
