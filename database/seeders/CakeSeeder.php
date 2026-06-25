<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CakeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data=[
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>250.99,
                'photo'=>'imgs\تورته.jpg'
            ],
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>200.99,
                'photo'=>'imgs\تورته2.jpg'
            ],
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>199.99,
                'photo'=>'imgs\تورته3.jpg'
            ],
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>300.99,
                'photo'=>'imgs\تورته4.jpg'
            ],
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>299.99,
                'photo'=>'imgs\تورته5.jpg'
            ],
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>150.99,
                'photo'=>'imgs\كحك1.jpg'
            ],
            [
                'name'=>'Chocolate Cake',
                'description'=>'Rich and moist chocolate cake with a creamy chocolate frosting.',
                'price'=>275.99 ,
                'photo'=>'imgs\كحك2.jpg'
            ],
                

            ];
            DB::table('cakes')->insert($data);
    }
}
