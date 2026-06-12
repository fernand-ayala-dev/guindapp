<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clubs')->insert( [
            [
                'name' => 'Curupayti',
                'address' => 'Acassuso 2450, Hurlingham',
                'phone' => '1153632312',
                'email' => 'curupaytirugby.com.ar',
                'shield' => 'clubs/curupayti.png',
            ],

            [
                'name' => 'CASI',
                'address' => 'Roque Sáenz Peña 499, San Isidro',
                'phone' => '4743-4242',
                'email' => ' casi@casi.org.ar',
                'shield' => 'clubs/casi.png',
            ],

            [
                'name' => 'San Fernando',
                'address' => 'Sarmiento y Escalada, San Fernando (1646)',
                'phone' => '1156330226',
                'email' => 'capitaniarugby@clubsanfernando.org.ar',
                'shield' => 'clubs/sanfernando.png',
            ],

            [
                'name' => 'Regatas Bella Vista',
                'address' => 'Av. Francia 1950. Bella Vista',
                'phone' => '4666-0055',
                'email' => ' secretaria@regatasbellavista.com.ar',
                'shield' => 'clubs/regatas.png',
            ],

            [
                'name' => 'SIC',
                'address' => 'Av. Blanco Encalada 404, San Isidro',
                'phone' => '4766-2030',
                'email' => ' administracion@sanisidroclub.com.ar',
                'shield' => 'clubs/sic.png',
            ],

            [
                'name' => 'Los Matreros',
                'address' => 'Sarmiento 1371, Morón ',
                'phone' => '4629-7890',
                'email' => 'losmatrerosrugbyclub@gmail.com',
                'shield' => 'clubs/matreros.png',
            ],
            [
                'name' => 'Hurling',
                'address' => 'Coronel José de San Martín 5415, Hurlingham ',
                'phone' => '11 5303-9200',
                'email' => 'info@hurlingclub.com.ar',
                'shield' => 'clubs/hurling.png',
            ],
        ]);


    }
}
