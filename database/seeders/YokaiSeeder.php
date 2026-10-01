<?php

namespace Database\Seeders;

use App\Models\Yokai;
use Illuminate\Database\Seeder;

class YokaiSeeder extends Seeder
{
    public function run(): void
    {
        $yokais = [
            [
                'nom' => 'Kappa',
                'description' => "Créature aquatique des rivières et des étangs, avec un bec, une carapace et un creux rempli d'eau sur la tête. On dit qu'il adore les concombres.",
                'faiblesse' => "L'eau de son crâne : s'il la renverse, il perd sa force. Très poli, il rend un salut s'il en reçoit un.",
            ],
            [
                'nom' => 'Oni',
                'description' => "Ogre cornu à la peau rouge ou bleue, armé d'un gourdin hérissé de pointes (kanabō). Il incarne le malheur et la violence.",
                'faiblesse' => "Les graines de soja grillées lancées lors de Setsubun, qui servent à le chasser.",
            ],
            [
                'nom' => 'Yuki-onna',
                'description' => "Femme des neiges, à la peau très pâle, qui apparaît lors des tempêtes de neige et peut glacer les voyageurs égarés.",
                'faiblesse' => "La chaleur : elle fond ou s'évanouit au contact du feu ou du soleil.",
            ],
            [
                'nom' => 'Tengu',
                'description' => "Esprit des montagnes au long nez ou au bec d'oiseau, doué en arts martiaux, souvent associé aux ermites de montagne.",
                'faiblesse' => "Son orgueil : il se laisse facilement piéger par la vantardise ou la flatterie.",
            ],
            [
                'nom' => 'Kitsune',
                'description' => "Renard magique qui gagne de nouvelles queues en vieillissant (jusqu'à neuf) et peut prendre forme humaine.",
                'faiblesse' => "Les chiens : dans de nombreux récits, il en a peur et peut être démasqué par eux.",
            ],
        ];

        foreach ($yokais as $yokai) {
            Yokai::create($yokai);
        }
    }
}
