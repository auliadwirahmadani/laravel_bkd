<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = fake();
        $statuses = ['H', 'I', 'TK'];

        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $period = CarbonPeriod::create($start, $end);

        $users = User::all();
        $now = now();
        $data = [];

        foreach ($users as $user) {
            foreach ($period as $tanggal) {
                if ($tanggal->isWeekend()) {
                    continue;
                }

                $data[] = [
                    'user_id' => $user->id,
                    'tanggal' => $tanggal->format('Y-m-d'),
                    'status' => $faker->randomElement($statuses),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($data, 500) as $chunk) {
            Absensi::insertOrIgnore($chunk);
        }
    }
}
