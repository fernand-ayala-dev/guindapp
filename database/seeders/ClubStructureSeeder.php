<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Club;
use App\Services\ClubService;
use Illuminate\Database\Seeder;

class ClubStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $service =app(ClubService::class);

        foreach(Club::all() as $club) {

        if($club->divisiones()->exists()) {
                continue;
            }

             $service->create($club);
        }
    }
}
