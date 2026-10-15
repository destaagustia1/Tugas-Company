<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder 
{
    public function run(): void 
    {
        $data = [
            [
                'title' => 'Nike',
                'description' => 'Lembaran film transfer logo Nike',
                'teknologi' => 'Screen Printing',
                'material' => 'Transpaper Film',
                'color' => 'Black',
                'image' => 'images1',
                'status' => 'Preeorder'
            ],
            [
                'title' => 'SHOELACES Black',
                'description' => 'Tali sepatu flat sablon teks SHOELACES',
                'teknologi' => 'Electric iron, Press machine',
                'material' => 'Polyester Shoelaces',
                'color' => 'Black base, White print',
                'image' => 'images2',
                'status' => 'QC Checking'
            ],
            [
                'title' => 'SHOELACES Grey',
                'description' => 'Tali sepatu flat sablon teks SHOELACES',
                'teknologi' => 'Electric iron, Press machine',
                'material' => 'Polyester Shoelaces',
                'color' => 'Grey base, White print',
                'image' => 'images3',
                'status' => 'QC Checking'
            ],
            [
                'title' => 'Strip',
                'description' => 'Transfer logo Strip',
                'teknologi' => 'Screen Printing',
                'material' => 'Transpaper',
                'color' => 'Black',
                'image' => 'images4',
                'status' => 'QC Pass'
            ],
            [
                'title' => 'Adidas Diamond',
                'description' => 'Transfer logo Adidas',
                'teknologi' => 'Screen Printing',
                'material' => 'Transpaper',
                'color' => 'Black',
                'image' => 'images5',
                'status' => 'QC Pass'
            ],
            [
                'title' => 'Adidas Miring',
                'description' => 'Transfer logo Adidas miring',
                'teknologi' => 'Screen Printing',
                'material' => 'Transpeper',
                'color' => 'Black',
                'image' => 'images6',
                'status' => 'QC Pass'
            ],
            [
                'title' => 'Hey Dude HEY COMF',
                'description' => 'Transfer logo HEY DUDE',
                'teknologi' => 'Screen Printing',
                'material' => 'Transpeper',
                'color' => 'Dark Brown',
                'image' => 'images7',
                'status' => 'On Machine'
            ],
            [
                'title' => 'Label Strip >4040<',
                'description' => 'Strip label size >4040<',
                'teknologi' => 'Screen Printing',
                'material' => 'Woven TapeT',
                'color' => 'White base, Black print',
                'image' => 'images8',
                'status' => 'QC Checking'
            ],
            [
                'title' => 'Wavy Carbon Overlay',
                'description' => 'Overlay gelombang tekstur carbon',
                'teknologi' => 'Screen Printing',
                'material' => 'Transpaper',
                'color' => 'Black',
                'image' => 'images9',
                'status' => 'Sample'
            ],
            [
                'title' => 'SHOELACES White',
                'description' => 'Tali sepatu flat sablon teks SHOELACES',
                'teknologi' => 'Electric iron, Press machine',
                'material' => 'Polyester Shoelaces',
                'color' => 'White base, Black print',
                'image' => 'images10',
                'status' => 'QC Checking'
            ],
        ];

        foreach ($data as $item) { 
            Product::create($item); 
        }
    }
}