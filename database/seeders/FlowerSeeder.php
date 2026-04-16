<?php

namespace Database\Seeders;

use App\Models\Flower;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FlowerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $flowers = [
            ['name' => 'Vilde markblomster', 'description' => 'En blanding af sæsonens blomster', 'price' => 99.00, 'category_id' => 3],
            ['name' => 'Enkel hverdagsbuket', 'description' => 'En enkel buket med et elegant udtryk', 'price' => 129.00, 'category_id' => 3],
            ['name' => 'Smuk fødselsdagsbuket', 'description' => 'En stilfuld buket med fokus på enkelhed', 'price' => 169.00, 'category_id' => 2],
            ['name' => 'Farverig fødselsdagsbuketr', 'description' => 'En frisk buket til enhver anledning', 'price' => 199.00, 'category_id' => 2],
            ['name' => 'Den perfekte fødselsdagsgave', 'description' => 'En farverig buket, der gør dagen lidt ekstra særlig', 'price' => 209.00, 'category_id' => 2],
            ['name' => 'Stilfuld kondolencebuket', 'description' => 'Inspireret af naturens egne nuancer', 'price' => 209.00, 'category_id' => 4],
            ['name' => 'Buket til den store dag', 'description' => 'Fyldt med sæsonens smukkeste farver', 'price' => 359.00, 'category_id' => 1],
            ['name' => 'Elegant bryllupsbuket', 'description' => 'En romantisk buket skabt til at fejre kærligheden', 'price' => 379.00, 'category_id' => 1],
        ];

        foreach ($flowers as $flower) {
            Flower::create($flower);
        }
    }
}
