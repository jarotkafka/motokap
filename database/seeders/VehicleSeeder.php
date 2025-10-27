<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            // Cars
            [
                'name' => 'Mitsubishi Pajero Sport 2019',
                'type' => 'car',
                'year' => 2019,
                'price' => 450000000,
                'description' => 'SUV tangguh dengan performa off-road yang luar biasa. Mesin 2.4L turbo diesel, 7-seater, fitur keselamatan lengkap.',
                'image' => 'pajero1.jpg',
                'specs' => [
                    'engine' => '2.4L Turbo Diesel',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Diesel',
                    'seats' => '7',
                    'color' => 'White',
                    'mileage' => '85000 km'
                ]
            ],
            [
                'name' => 'Toyota Innova 2018',
                'type' => 'car',
                'year' => 2018,
                'price' => 280000000,
                'description' => 'MPV keluarga yang nyaman dan irit bahan bakar. Cocok untuk perjalanan jauh dengan keluarga.',
                'image' => 'inova3.jpg',
                'specs' => [
                    'engine' => '2.0L Petrol',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'seats' => '8',
                    'color' => 'Silver',
                    'mileage' => '120000 km'
                ]
            ],
            [
                'name' => 'Toyota Rush 2020',
                'type' => 'car',
                'year' => 2020,
                'price' => 220000000,
                'description' => 'SUV kompak yang lincah di perkotaan dan tangguh di jalanan off-road.',
                'image' => 'rush2.jpg',
                'specs' => [
                    'engine' => '1.5L Petrol',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'seats' => '7',
                    'color' => 'Black',
                    'mileage' => '65000 km'
                ]
            ],
            [
                'name' => 'Honda BR-V 2021',
                'type' => 'car',
                'year' => 2021,
                'price' => 195000000,
                'description' => 'SUV modern dengan desain stylish dan fitur canggih. Cocok untuk keluarga muda.',
                'image' => 'mobil1.jpg',
                'specs' => [
                    'engine' => '1.5L Petrol',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'seats' => '7',
                    'color' => 'Red',
                    'mileage' => '45000 km'
                ]
            ],
            [
                'name' => 'Daihatsu Terios 2020',
                'type' => 'car',
                'year' => 2020,
                'price' => 180000000,
                'description' => 'SUV tangguh dengan ground clearance tinggi. Cocok untuk berbagai kondisi jalan.',
                'image' => 'mobil2.jpg',
                'specs' => [
                    'engine' => '1.5L Petrol',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'seats' => '7',
                    'color' => 'White',
                    'mileage' => '55000 km'
                ]
            ],
            // Motorcycles
            [
                'name' => 'Yamaha Aerox 2021',
                'type' => 'motorcycle',
                'year' => 2021,
                'price' => 25000000,
                'description' => 'Skuter matic premium dengan desain sporty dan performa tangguh. Cocok untuk harian dan touring.',
                'image' => 'download (9).jpg',
                'specs' => [
                    'engine' => '155cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'Blue',
                    'mileage' => '15000 km'
                ]
            ],
            [
                'name' => 'Honda Vario 150 2020',
                'type' => 'motorcycle',
                'year' => 2020,
                'price' => 18000000,
                'description' => 'Skuter matic legendaris dengan mesin 150cc yang bertenaga dan irit bahan bakar.',
                'image' => 'download (10).jpg',
                'specs' => [
                    'engine' => '150cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'Black',
                    'mileage' => '25000 km'
                ]
            ],
            [
                'name' => 'Yamaha NMAX 2019',
                'type' => 'motorcycle',
                'year' => 2019,
                'price' => 22000000,
                'description' => 'Skuter premium dengan desain maksimal dan performa tinggi. Cocok untuk berbagai kebutuhan.',
                'image' => 'download (11).jpg',
                'specs' => [
                    'engine' => '155cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'Red',
                    'mileage' => '30000 km'
                ]
            ],
            [
                'name' => 'Honda Scoopy 2021',
                'type' => 'motorcycle',
                'year' => 2021,
                'price' => 20000000,
                'description' => 'Skuter fashion dengan desain elegan dan fitur modern. Cocok untuk wanita.',
                'image' => 'download (12).jpg',
                'specs' => [
                    'engine' => '110cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'White',
                    'mileage' => '18000 km'
                ]
            ],
            [
                'name' => 'CFMOTO Ibex 450 2023',
                'type' => 'motorcycle',
                'year' => 2023,
                'price' => 85000000,
                'description' => 'Adventure bike premium dengan mesin 450cc. Cocok untuk off-road dan touring jarak jauh.',
                'image' => 'CFMOTO 2025 Ibex 450.jpg',
                'specs' => [
                    'engine' => '450cc',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'type' => 'Adventure',
                    'color' => 'Orange',
                    'mileage' => '5000 km'
                ]
            ],
            // Additional vehicles using remaining images
            [
                'name' => 'Honda Beat 2022',
                'type' => 'motorcycle',
                'year' => 2022,
                'price' => 17000000,
                'description' => 'Skuter matic ringan dan lincah untuk mobilitas harian di perkotaan.',
                'image' => 'download (13).jpg',
                'specs' => [
                    'engine' => '110cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'Pink',
                    'mileage' => '12000 km'
                ]
            ],
            [
                'name' => 'Yamaha Mio 2021',
                'type' => 'motorcycle',
                'year' => 2021,
                'price' => 16000000,
                'description' => 'Skuter matic ekonomis dengan desain simpel dan performa handal.',
                'image' => 'download (14).jpg',
                'specs' => [
                    'engine' => '125cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'Blue',
                    'mileage' => '22000 km'
                ]
            ],
            [
                'name' => 'Honda PCX 2020',
                'type' => 'motorcycle',
                'year' => 2020,
                'price' => 28000000,
                'description' => 'Skuter premium dengan fitur modern dan performa tinggi.',
                'image' => 'download (15).jpg',
                'specs' => [
                    'engine' => '160cc',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'type' => 'Scooter',
                    'color' => 'Black',
                    'mileage' => '18000 km'
                ]
            ],
            [
                'name' => 'Suzuki GSX-R150 2022',
                'type' => 'motorcycle',
                'year' => 2022,
                'price' => 35000000,
                'description' => 'Sport bike entry-level dengan performa tangguh dan handling prima.',
                'image' => 'download (16).jpg',
                'specs' => [
                    'engine' => '150cc',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'type' => 'Sport',
                    'color' => 'Red',
                    'mileage' => '8000 km'
                ]
            ],
            [
                'name' => 'Kawasaki Ninja 250 2021',
                'type' => 'motorcycle',
                'year' => 2021,
                'price' => 65000000,
                'description' => 'Sport bike medium dengan mesin 250cc dan teknologi canggih.',
                'image' => 'download (17).jpg',
                'specs' => [
                    'engine' => '250cc',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'type' => 'Sport',
                    'color' => 'Green',
                    'mileage' => '15000 km'
                ]
            ],
            // Additional cars using remaining images
            [
                'name' => 'Mitsubishi Pajero Sport 2020',
                'type' => 'car',
                'year' => 2020,
                'price' => 480000000,
                'description' => 'SUV premium dengan fitur terbaru dan kenyamanan maksimal.',
                'image' => 'pajero4.jpg',
                'specs' => [
                    'engine' => '2.4L Turbo Diesel',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Diesel',
                    'seats' => '7',
                    'color' => 'Black',
                    'mileage' => '45000 km'
                ]
            ],
            [
                'name' => 'Toyota Avanza 2021',
                'type' => 'car',
                'year' => 2021,
                'price' => 210000000,
                'description' => 'MPV keluarga dengan desain modern dan fitur keselamatan lengkap.',
                'image' => 'mobil3.jpg',
                'specs' => [
                    'engine' => '1.5L Petrol',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'seats' => '7',
                    'color' => 'Silver',
                    'mileage' => '35000 km'
                ]
            ],
            [
                'name' => 'Honda Mobilio 2020',
                'type' => 'car',
                'year' => 2020,
                'price' => 190000000,
                'description' => 'MPV stylish dengan interior luas dan fitur canggih.',
                'image' => 'mobil4.jpg',
                'specs' => [
                    'engine' => '1.5L Petrol',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'seats' => '7',
                    'color' => 'White',
                    'mileage' => '52000 km'
                ]
            ],
            [
                'name' => 'Suzuki Ertiga 2022',
                'type' => 'car',
                'year' => 2022,
                'price' => 225000000,
                'description' => 'MPV modern dengan ground clearance tinggi dan performa handal.',
                'image' => 'mobil5.jpg',
                'specs' => [
                    'engine' => '1.5L Petrol',
                    'transmission' => 'Manual',
                    'fuel_type' => 'Petrol',
                    'seats' => '7',
                    'color' => 'Blue',
                    'mileage' => '28000 km'
                ]
            ]
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
