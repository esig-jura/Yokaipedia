<?php

namespace Database\Seeders;

use App\Models\Yokai;
use App\Models\Danger;
use App\Models\Pays;
use Illuminate\Database\Seeder;

class YokaiSeeder extends Seeder
{
    public function run(): void
    {

        $japon = Pays::where('nom', 'Japon')->firstOrFail();
        $chine = Pays::where('nom', 'Chine')->firstOrFail();
        $coree = Pays::where('nom', 'Corée du Sud')->firstOrFail();
        $dangers = Danger::pluck('id', 'niveau'); // ['*' => 1, '**' => 2, '***' => 3]

        $yokais = [
            [
                'nom' => 'Kappa',
                'description' => "Créature aquatique des rivières et des étangs, avec un bec, une carapace et un creux rempli d'eau sur la tête. On dit qu'il adore les concombres.",
                'faiblesse' => "L'eau de son crâne : s'il la renverse, il perd sa force. Très poli, il rend un salut s'il en reçoit un.",
                'wikipedia_titre' => "Kappa (mythologie)",
                'pays_id' => $japon->id,
                'danger_id' => $dangers['*'],
            ],
            [
                'nom' => 'Oni',
                'description' => "Ogre cornu à la peau rouge ou bleue, armé d'un gourdin hérissé de pointes (kanabō). Il incarne le malheur et la violence.",
                'faiblesse' => "Les graines de soja grillées lancées lors de Setsubun, qui servent à le chasser.",
                'wikipedia_titre' => "Oni",
                'pays_id' => $japon->id,
                'danger_id' => $dangers['**'],
            ],
            [
                'nom' => 'Yuki-onna',
                'description' => "Femme des neiges, à la peau très pâle, qui apparaît lors des tempêtes de neige et peut glacer les voyageurs égarés.",
                'faiblesse' => "La chaleur : elle fond ou s'évanouit au contact du feu ou du soleil.",
                'wikipedia_titre' => "Yuki-onna",
                'pays_id' => $japon->id,
                'danger_id' => $dangers['***'],
            ],
            [
                'nom' => 'Tengu',
                'description' => "Esprit des montagnes au long nez ou au bec d'oiseau, doué en arts martiaux, souvent associé aux ermites de montagne.",
                'faiblesse' => "Son orgueil : il se laisse facilement piéger par la vantardise ou la flatterie.",
                'wikipedia_titre' => "Tengu (folklore)",
                'pays_id' => $japon->id,
                'danger_id' => $dangers['**'],
            ],
            [
                'nom' => 'Kitsune',
                'description' => "Renard magique qui gagne de nouvelles queues en vieillissant (jusqu'à neuf) et peut prendre forme humaine.",
                'faiblesse' => "Les chiens : dans de nombreux récits, il en a peur et peut être démasqué par eux.",
                'wikipedia_titre' => "Kitsuné",
                'pays_id' => $japon->id,
                'danger_id' => $dangers['*'],
            ],
            [
                'nom' => 'Nian',
                'description' => "Monstre de la légende du Nouvel An chinois, qui descendrait des montagnes ou de la mer à la fin de l'hiver pour s'en prendre aux villages.",
                'faiblesse' => "Le rouge, le feu et les bruits forts : d'où les pétards et les décorations rouges du Nouvel An.",
                'wikipedia_titre' => "Nian",
                'pays_id' => $chine->id,
                'danger_id' => $dangers['**'],
            ],
            [
                'nom' => 'Dokkaebi',
                'description' => "Être espiègle du folklore coréen, souvent représenté avec un gourdin magique. Il aime la lutte et les farces, et peut aussi récompenser les gens qu'il apprécie.",
                'faiblesse' => "Dans certains récits, le sang de cheval.",
                'wikipedia_titre' => "Dokkaebi",
                'pays_id' => $coree->id,
                'danger_id' => $dangers['*'],
            ],
        ];

        foreach ($yokais as $yokai) {
            Yokai::updateOrCreate(['nom' => $yokai['nom']], $yokai);
        }
    }
}
