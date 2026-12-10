<?php

namespace Database\Seeders;

use App\Models\CulturalEntry;
use App\Support\CulturalCollection;
use Illuminate\Database\Seeder;

class CulturalCollectionSeeder extends Seeder
{
    /** Add starter examples without replacing records already curated by the project. */
    public function run(): void
    {
        foreach (CulturalCollection::all() as $record) {
            CulturalEntry::firstOrCreate(['slug' => $record['slug']], $record);
        }
    }
}
