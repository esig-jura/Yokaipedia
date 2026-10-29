<?php

namespace Database\Seeders;

use App\Models\Pays;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pays = [
            [
                'nom' => 'Japon',
                'info' => 'Archipel d\'Asie de l\'Est, terre d\'origine de nombreux yōkais.',
                'nombre_habitants' => null,
            ],
            [
                'nom' => 'Chine',
                'info' => 'Pays d\'Asie de l\'Est dont le folklore compte les yāoguài (妖怪), esprits et créatures surnaturelles qui ont influencé les yōkais japonais.',
                'nombre_habitants' => null,
            ],
            [
                'nom' => 'Corée du Sud',
                'info' => 'Pays d\'Asie de l\'Est dont le folklore compte les dokkaebi, esprits espiègles comparables aux yōkais japonais.',
                'nombre_habitants' => null,
            ],
        ];

        foreach ($pays as $p) {
            Pays::updateOrCreate(['nom' => $p['nom']], $p);
        }
    }
}
