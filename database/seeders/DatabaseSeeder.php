<?php

namespace Database\Seeders;

use App\Models\ProfileProperty;
use App\Models\ProfilePropertyValue;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $properties = [
            [
                'key' => 'household_size',
                'label' => 'Huishoudgrootte',
                'value_type' => 'integer',
                'config' => ['min' => 1, 'max' => 8],
                'is_required' => true,
                'sort_order' => 10,
            ],
            [
                'key' => 'budget',
                'label' => 'Maandbudget',
                'value_type' => 'integer',
                'config' => ['min' => 300, 'max' => 5000, 'currency' => 'EUR'],
                'is_required' => true,
                'sort_order' => 20,
            ],
            [
                'key' => 'lifestyle',
                'label' => 'Leefstijl',
                'value_type' => 'select',
                'config' => ['options' => ['quiet', 'balanced', 'social']],
                'is_required' => true,
                'sort_order' => 30,
            ],
            [
                'key' => 'children',
                'label' => 'Kinderen',
                'value_type' => 'boolean',
                'config' => null,
                'is_required' => false,
                'sort_order' => 40,
            ],
            [
                'key' => 'pets',
                'label' => 'Huisdieren',
                'value_type' => 'boolean',
                'config' => null,
                'is_required' => false,
                'sort_order' => 50,
            ],
            [
                'key' => 'work_from_home',
                'label' => 'Werk vanuit huis',
                'value_type' => 'boolean',
                'config' => null,
                'is_required' => false,
                'sort_order' => 60,
            ],
            [
                'key' => 'move_in_date',
                'label' => 'Gewenste startdatum',
                'value_type' => 'date',
                'config' => null,
                'is_required' => false,
                'sort_order' => 70,
            ],
        ];

        foreach ($properties as $propertyData) {
            ProfileProperty::query()->updateOrCreate(
                ['key' => $propertyData['key']],
                $propertyData
            );
        }

        $user = User::query()->firstOrCreate(
            ['email' => 'demo@haas.local'],
            [
                'name' => 'Demo User',
                'password' => 'password',
            ]
        );

        $seedValues = [
            'household_size' => 2,
            'budget' => 1200,
            'lifestyle' => 'balanced',
            'children' => false,
            'pets' => true,
            'work_from_home' => true,
            'move_in_date' => '2026-09-01',
        ];

        foreach ($seedValues as $key => $rawValue) {
            $property = ProfileProperty::query()->where('key', $key)->first();

            if ($property === null) {
                continue;
            }

            ProfilePropertyValue::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'profile_property_id' => $property->id,
                ],
                ['value' => ['raw' => $rawValue]]
            );
        }
    }
}
