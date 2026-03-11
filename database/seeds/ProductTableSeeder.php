<?php

use Illuminate\Database\Seeder;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product = new \App\Product([
            'pic_name' => 'potter.jpeg',
            'name'     => 'Harry Potter',
            'description' => 'Es geht um Zauberer und Hexen.',
            'color'    => 'green',
            'category' => 'book',
            'size'     => 'small',
            'price'    => '12'
        ]);
        
        $product-> save();
        
    }
}
