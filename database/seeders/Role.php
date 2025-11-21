<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpatieRole::firstOrCreate(['name' => 'admin']);
        SpatieRole::firstOrCreate(['name' => 'user']);
        SpatieRole::firstOrCreate(['name' => 'guest']);
        SpatieRole::firstOrCreate(['name' => 'super-admin']);
        SpatieRole::firstOrCreate(['name' => 'manager']);
        SpatieRole::firstOrCreate(['name' => 'editor']);
        SpatieRole::firstOrCreate(['name' => 'viewer']);
    }
}
