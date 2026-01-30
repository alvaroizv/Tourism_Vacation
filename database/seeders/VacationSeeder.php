<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vacation;
use App\Models\Type;

class VacationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Obtenemos tus tipos existentes
        $allTypes = Type::all();

        if ($allTypes->isEmpty()) {
            $this->command->error("No hay tipos en la DB. Crea uno primero.");
            return;
        }

        // 2. Definimos las 10 vacaciones (Respetando límites de tu tabla)
        $vacaciones = [
            [
                'title'   => 'Crucero Islas Griegas', // Máx 35
                'desc'    => 'Sol y mar por Santorini y Mykonos.', // Máx 80
                'price'   => 1200.00,
                'country' => 'Grecia', // Máx 40
            ],
            [
                'title'   => 'Safari Serengueti',
                'desc'    => 'Observa leones en su hábitat natural.',
                'price'   => 3500.50,
                'country' => 'Tanzania',
            ],
            [
                'title'   => 'Ruta Samurai Kioto',
                'desc'    => 'Descubre templos y cultura japonesa.',
                'price'   => 2800.00,
                'country' => 'Japón',
            ],
            [
                'title'   => 'Relax en Maldivas',
                'desc'    => 'Aguas cristalinas y playas blancas.',
                'price'   => 4200.75,
                'country' => 'Maldivas',
            ],
            [
                'title'   => 'Vinos en la Toscana',
                'desc'    => 'Ruta gourmet entre viñedos italianos.',
                'price'   => 950.00,
                'country' => 'Italia',
            ],
            [
                'title'   => 'Nueva York Total',
                'desc'    => 'Magia en Times Square y Central Park.',
                'price'   => 1800.00,
                'country' => 'EEUU',
            ],
            [
                'title'   => 'Pirámides de Egipto',
                'desc'    => 'Misterios de Giza y crucero por Nilo.',
                'price'   => 1450.25,
                'country' => 'Egipto',
            ],
            [
                'title'   => 'Aventura en Amazonas',
                'desc'    => 'Ecoturismo en el pulmón del mundo.',
                'price'   => 2300.00,
                'country' => 'Brasil',
            ],
            [
                'title'   => 'Auroras en Islandia',
                'desc'    => 'Luces boreales y baños termales.',
                'price'   => 2600.00,
                'country' => 'Islandia',
            ],
            [
                'title'   => 'Cimas de los Alpes',
                'desc'    => 'Senderismo por picos de altura.',
                'price'   => 2150.80,
                'country' => 'Suiza',
            ],
        ];

        // 3. Inserción asignando idtype aleatorio
        foreach ($vacaciones as $data) {
            $data['idtype'] = $allTypes->random()->id;
            Vacation::create($data);
        }

        $this->command->info("¡10 vacaciones creadas correctamente!");
    }
}