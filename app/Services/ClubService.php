<?php

namespace App\Services;
use App\Models\Club;
use App\Models\Category;
class ClubService
{
    /**
     * Create a new class instance.
     */
    public function create(Club $club ):void {

       $categories = [
            'Infantiles' => [
                ['name' => 'M7',  'min_age' => 0,  'max_age' => 7],
                ['name' => 'M8',  'min_age' => 8,  'max_age' => 8],
                ['name' => 'M9',  'min_age' => 9,  'max_age' => 9],
                ['name' => 'M10', 'min_age' => 10, 'max_age' => 10],
                ['name' => 'M11', 'min_age' => 11, 'max_age' => 11],
                ['name' => 'M12', 'min_age' => 12, 'max_age' => 12],
                ['name' => 'M13', 'min_age' => 13, 'max_age' => 13],
                ['name' => 'M14', 'min_age' => 14, 'max_age' => 14],
            ],

            'Juveniles' => [
                ['name' => 'M15', 'min_age' => 15, 'max_age' => 15],
                ['name' => 'M16', 'min_age' => 16, 'max_age' => 16],
                ['name' => 'M17', 'min_age' => 17, 'max_age' => 17],
                ['name' => 'M18', 'min_age' => 18, 'max_age' => 18],
            ],

            'Plantel Superior' => [
                [
                    'name' => 'Plantel Superior',
                    'min_age' => 19,
                    'max_age' => 99,
                ]
            ]


        ];

        foreach (array_keys ($categories) as $divisionName) {
            $division= $club->divisiones()->create([
                'name' => $divisionName,
            ]);

            foreach ($categories[$divisionName] as $index => $category) {
                Category::create([
                    'club_id' => $club->id,
                    'division_id' => $division->id,
                    'name' => $category['name'],
                    'min_age' => $category['min_age'],
                    'max_age' => $category['max_age'],
                    'order' => $index +1,
                    'active' => true,
                ]);
            }
        }
    }
}
