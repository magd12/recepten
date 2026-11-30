<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

class StepsSeeder extends Seeder
{
    public function run(): void
    {
        $stappen = [
            'Spaghetti aglio e olio' => [
                ['Kook de spaghetti volgens de verpakking.', null],
                ['Bak de knoflook zachtjes in veel olijfolie.', 'Laat de knoflook niet bruin worden, dan wordt hij bitter.'],
                ['Meng de pasta door de olie en strooi er peterselie over.', null],
            ],
            'Pasta pesto met tomaatjes' => [
                ['Kook de pasta.', null],
                ['Halveer de tomaatjes en bak ze kort.', null],
                ['Roer de pesto en de tomaatjes door de pasta.', 'Bewaar een beetje kookwater om de saus smeuïg te maken.'],
            ],
            'Pizza van wraps' => [
                ['Verwarm de oven voor op 200 graden.', null],
                ['Besmeer de wrap met tomatensaus en beleg hem.', null],
                ['Bak de wrap 8 minuten in de oven.', 'Leg de wrap op een rooster, dan wordt de bodem knapperig.'],
            ],
            'Roti met kip' => [
                ['Bak de ui en de masala in olie.', null],
                ['Voeg de kip, aardappel en kousenband toe en stoof 40 minuten.', 'Doe een beetje water erbij als het te droog wordt.'],
                ['Verwarm de roti en serveer alles samen.', null],
            ],
            'Surinaamse nasi' => [
                ['Kook de rijst en laat hem afkoelen.', 'Rijst van gisteren werkt het beste.'],
                ['Bak de kip met ui en knoflook.', null],
                ['Voeg de rijst, groenten en ketjap toe en bak alles om.', null],
            ],
            'Kipshoarma uit de pan' => [
                ['Snijd de kip in reepjes en meng met de kruiden.', null],
                ['Bak de kip in een hete pan.', null],
                ['Verwarm het pitabrood en vul het met kip, sla en saus.', null],
            ],
            'Turkse linzensoep' => [
                ['Bak de ui en wortel zacht.', null],
                ['Voeg de linzen en bouillon toe en kook 25 minuten.', null],
                ['Pureer de soep en breng op smaak met citroen.', 'Een beetje komijn maakt de soep extra lekker.'],
            ],
            'Nasi goreng' => [
                ['Bak een ei en zet het apart.', null],
                ['Bak de prei met sambal en ketjap.', null],
                ['Voeg de rijst toe, bak alles om en leg het ei erop.', null],
            ],
            'Saté van kip' => [
                ['Snijd de kip in blokjes en rijg ze aan stokjes.', 'Leg de houten stokjes eerst in water, dan verbranden ze niet.'],
                ['Grill de saté in een grillpan.', null],
                ['Verwarm de pindasaus en giet die over de saté.', null],
            ],
            'Boerenkoolstamppot' => [
                ['Kook de aardappels met de boerenkool in 25 minuten gaar.', null],
                ['Verwarm de rookworst in het kookwater.', null],
                ['Stamp alles fijn met melk en boter.', 'Een scheutje azijn maakt de stamppot frisser.'],
            ],
            'Pannenkoeken' => [
                ['Meng het meel, de melk en de eieren tot een glad beslag.', null],
                ['Bak de pannenkoeken in een hete pan met boter.', 'De eerste pannenkoek mislukt bijna altijd. Dat is normaal.'],
            ],
            'Erwtensoep' => [
                ['Kook de spliterwten een uur in bouillon.', null],
                ['Voeg de groenten en de rookworst toe en kook nog een half uur.', null],
                ['Roer tot de soep dik is.', 'De soep is nog lekkerder als je hem een dag laat staan.'],
            ],
        ];

        foreach ($stappen as $titel => $lijst) {
            $recipe = Recipe::where('title', $titel)->first();

            foreach ($lijst as $nummer => $stap) {
                $recipe->steps()->create([
                    'step_number' => $nummer + 1,
                    'description' => $stap[0],
                    'tip' => $stap[1],
                ]);
            }
        }
    }
}
