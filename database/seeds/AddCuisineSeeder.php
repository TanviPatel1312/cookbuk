<?php

use App\Cuisine;
use Illuminate\Database\Seeder;

class AddCuisineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $cuisines = ["African", "American", "Asian", "Caribbean", "European", "Latin American", "Cajun & Creole", "Chinese", "Cuban", "Eastern European", "Filipino", "French", "German", "Greek", "Indian", "Irish", "Italian", "Italian American", "Jamaican", "Japanese", "Jewish", "Korean", "Mediterranean", "Mexican", "Middle Eastern", 
        "Moroccan", "North African", "Persian", "Portuguese", "Scandinavian", "Soul Food", "South Asian", "Southeast Asian", "Southern", "Southwestern", "Spanish", "Tex-Mex", "Thai", "Turkish", "Vietnamese" ];
        foreach($cuisines as $cuisine)
        {
            Cuisine::insert([
                [
                    'cuisine_name' => $cuisine,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
            ]);
        }
    }
}
