<?php

namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Laptop Lenovo ThinkPad',
                'precio' => 4200000,
                'stock' => 5,
                'descripcion' => 'Portátil empresarial de alto rendimiento.',
            ],
            [
                'nombre' => 'Mouse Logitech MX Master',
                'precio' => 380000,
                'stock' => 12,
                'descripcion' => 'Mouse inalámbrico ergonómico.',
            ],
            [
                'nombre' => 'Teclado Mecánico Redragon',
                'precio' => 290000,
                'stock' => 8,
                'descripcion' => 'Teclado mecánico retroiluminado.',
            ],
            [
                'nombre' => 'Monitor Samsung 27"',
                'precio' => 1200000,
                'stock' => 4,
                'descripcion' => 'Monitor Full HD de 27 pulgadas.',
            ],
            [
                'nombre' => 'Disco SSD Kingston 1TB',
                'precio' => 480000,
                'stock' => 10,
                'descripcion' => 'Almacenamiento sólido de alta velocidad.',
            ],
            [
                'nombre' => 'Audífonos Sony WH-1000XM5',
                'precio' => 1800000,
                'stock' => 6,
                'descripcion' => 'Cancelación activa de ruido.',
            ],
            [
                'nombre' => 'Webcam Logitech C920',
                'precio' => 420000,
                'stock' => 9,
                'descripcion' => 'Cámara Full HD para videollamadas.',
            ],
            [
                'nombre' => 'Tablet Samsung Galaxy Tab A8',
                'precio' => 950000,
                'stock' => 7,
                'descripcion' => 'Tablet multimedia de 10.5".',
            ],
            [
                'nombre' => 'Router TP-Link AX3000',
                'precio' => 560000,
                'stock' => 11,
                'descripcion' => 'Router WiFi 6 de alta velocidad.',
            ],
            [
                'nombre' => 'Impresora HP LaserJet Pro',
                'precio' => 1350000,
                'stock' => 3,
                'descripcion' => 'Impresora láser monocromática.',
            ],
        ];

        foreach ($productos as $producto) {
            Product::create($producto);
        }
    }
}
