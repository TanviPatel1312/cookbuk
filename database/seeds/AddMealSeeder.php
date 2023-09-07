<?php

use App\Meal;
use Illuminate\Database\Seeder;

class AddMealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $meals = ['Breakfast', 'Lunch', 'Dinner', 'Brunch', 'Main', 'Snack'];
        foreach($meals as $meal)
        {
            Meal::insert([
                [
                    'meal_name' => $meal,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
            ]);
        }
    }
}
