<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('employees')->insert([
            [
                'firstname' => 'Purnama',
                'lastname' => 'Anaking',
                'email' => 'purnama.anaking@gmail.com',
                'age' => 20,
                'position_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'firstname' => 'Adzanil',
                'lastname' => 'Rachmadhi',
                'email' => 'adzanil.rachmadhi@gmail.com',
                'age' => 25,
                'position_id' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'firstname' => 'Berlian',
                'lastname' => 'Rahmy',
                'email' => 'berlian.rahmy@gmail.com',
                'age' => 23,
                'position_id' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        Employee::factory()
            ->count(10)
            ->recycle(Position::all())
            ->create();
    }
}
