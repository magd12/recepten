<?php

namespace Database\Seeders;

use App\Models\Cuisine;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipesSeeder extends Seeder
{
    public function run(): void
    {
        $recepten = [
            ['titel' => 'Spaghetti aglio e olio', 'intro' => 'Pasta met knoflook en olijfolie. Klaar in een kwartier.', 'tijd' => 15, 'personen' => 2, 'kosten' => 150, 'bron' => null, 'keuken' => 'Italiaans'],
            ['titel' => 'Pasta pesto met tomaatjes', 'intro' => 'Snelle pasta met pesto uit een potje en verse tomaatjes.', 'tijd' => 20, 'personen' => 2, 'kosten' => 225, 'bron' => 'Kookboek Studentenkeuken', 'keuken' => 'Italiaans'],
            ['titel' => 'Pizza van wraps', 'intro' => 'Knapperige minipizza op een wrap uit de oven.', 'tijd' => 20, 'personen' => 1, 'kosten' => 175, 'bron' => null, 'keuken' => 'Italiaans'],
            ['titel' => 'Roti met kip', 'intro' => 'Roti met kousenband, aardappel en kip in masala.', 'tijd' => 60, 'personen' => 4, 'kosten' => 350, 'bron' => 'Oma van Shanti', 'keuken' => 'Surinaams'],
            ['titel' => 'Surinaamse nasi', 'intro' => 'Gebakken rijst met kip, ketjap en groenten.', 'tijd' => 30, 'personen' => 3, 'kosten' => 275, 'bron' => null, 'keuken' => 'Surinaams'],
            ['titel' => 'Kipshoarma uit de pan', 'intro' => 'Kip met shoarmakruiden, pitabrood en knoflooksaus.', 'tijd' => 25, 'personen' => 2, 'kosten' => 300, 'bron' => null, 'keuken' => 'Turks'],
            ['titel' => 'Turkse linzensoep', 'intro' => 'Rode linzensoep met wortel en ui. Goedkoop en vullend.', 'tijd' => 35, 'personen' => 4, 'kosten' => 100, 'bron' => 'Kookboek Turks koken thuis', 'keuken' => 'Turks'],
            ['titel' => 'Nasi goreng', 'intro' => 'Gebakken rijst met ei, prei en sambal.', 'tijd' => 25, 'personen' => 2, 'kosten' => 200, 'bron' => null, 'keuken' => 'Indonesisch'],
            ['titel' => 'Saté van kip', 'intro' => 'Kipsaté met pindasaus uit een potje en rijst.', 'tijd' => 30, 'personen' => 2, 'kosten' => 325, 'bron' => 'Oma van Daan', 'keuken' => 'Indonesisch'],
            ['titel' => 'Boerenkoolstamppot', 'intro' => 'Stamppot met rookworst en jus. Echt winterse kost.', 'tijd' => 40, 'personen' => 4, 'kosten' => 250, 'bron' => null, 'keuken' => 'Hollands'],
            ['titel' => 'Pannenkoeken', 'intro' => 'Dunne pannenkoeken met stroop of suiker.', 'tijd' => 30, 'personen' => 3, 'kosten' => 75, 'bron' => 'Kookboek Studentenkeuken', 'keuken' => 'Hollands'],
            ['titel' => 'Erwtensoep', 'intro' => 'Dikke snert met rookworst. Lekker de dag erna.', 'tijd' => 90, 'personen' => 6, 'kosten' => 175, 'bron' => null, 'keuken' => 'Hollands'],
        ];

        foreach ($recepten as $recept) {
            $cuisine = Cuisine::where('name', $recept['keuken'])->first();

            Recipe::create([
                'title' => $recept['titel'],
                'intro' => $recept['intro'],
                'prep_time' => $recept['tijd'],
                'servings' => $recept['personen'],
                'cost_per_person' => $recept['kosten'],
                'source' => $recept['bron'],
                'cuisine_id' => $cuisine->id,
            ]);
        }
    }
}
