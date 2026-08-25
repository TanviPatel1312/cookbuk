<?php

use App\Diet;
use Illuminate\Database\Seeder;

class AddDietSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $diets = ['Vegetarian', 'Vegan', 'Dairy-Free', 'Gluten-Free', 'Nut-Free', 'Keto', 'Raw'];
        foreach($diets as $diet)
        {
            Diet::insert([
                [
                    'diet_name' => $diet,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
            ]);
        }
    }
}
