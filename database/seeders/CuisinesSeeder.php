<?php

namespace Database\Seeders;

use App\Models\Cuisine;
use Illuminate\Database\Seeder;

class CuisinesSeeder extends Seeder
{
    public function run(): void
    {
        Cuisine::create([
            'name' => 'Italiaans',
            'description' => 'Pasta, pizza en risotto. Veel smaak met weinig ingrediënten.',
        ]);

        Cuisine::create([
            'name' => 'Surinaams',
            'description' => 'Kruidig en vullend. Roti, nasi en pom zijn de bekendste gerechten.',
        ]);

        Cuisine::create([
            'name' => 'Turks',
            'description' => 'Gegrild vlees, brood en groenten. Vaak met yoghurt en knoflook.',
        ]);

        Cuisine::create([
            'name' => 'Indonesisch',
            'description' => 'Rijst, sambal en satésaus. Zoet, pittig en hartig tegelijk.',
        ]);

        Cuisine::create([
            'name' => 'Hollands',
            'description' => 'Stamppot, soep en pannenkoeken. Simpel en goedkoop.',
        ]);
    }
}
