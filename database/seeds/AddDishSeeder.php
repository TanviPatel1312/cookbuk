<?php

use App\Dish;
use Illuminate\Database\Seeder;

class AddDishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dishes = ['Pasta', 'Soup & Stews', 'Salad', 'Bread', 'Casserole', 'Chili', 'Cookies', 'Desserts', 'Dumplings', 'Flatbread', 'Frittata', 'Grain Bowl', 'Muffin', 'Pie', 'Quiche', 'Sandwich', 'Cake', 'Stir-Fry', 'Taco', 'Burger', 'Cheesecake', 'Cocktails', 'Curries', 'Dips', 'Enchiladas', 'Fried Rice', 'Gnocchi', 'Lasagna', 'Nachos', 'Pizza', 'Risotto', 'Smoothie'];
        foreach($dishes as $dish)
        {
            Dish::insert([
                [
                    'dish_name' => $dish,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
            ]);
        }
    }
}
