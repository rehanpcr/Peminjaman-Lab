<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class SyntheticFacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['DEMO-A', 'Gedung Pembelajaran', [
                ['DEMO-A01', 'Ruang Diskusi Meranti', 'ruang', 18, 'Papan tulis, TV presentasi'],
                ['DEMO-A02', 'Ruang Seminar Akasia', 'ruang', 60, 'Proyektor, mikrofon, Wi-Fi'],
                ['DEMO-A03', 'Ruang Kolaborasi Mahoni', 'ruang', 24, 'Papan tulis, Wi-Fi'],
            ]],
            ['DEMO-B', 'Gedung Teknologi', [
                ['DEMO-B01', 'Laboratorium Komputasi', 'laboratorium', 32, 'Komputer, proyektor'],
                ['DEMO-B02', 'Laboratorium Jaringan', 'laboratorium', 26, 'Komputer, perangkat jaringan'],
                ['DEMO-B03', 'Laboratorium Multimedia', 'laboratorium', 20, 'Komputer, perangkat audio'],
            ]],
        ];

        foreach ($facilities as [$code, $name, $rooms]) {
            $building = Building::firstOrCreate(['code' => $code], ['name' => $name]);
            foreach ($rooms as [$code, $name, $type, $capacity, $equipment]) {
                $building->rooms()->firstOrCreate(['code' => $code], compact('name', 'type', 'capacity', 'equipment') + ['floor' => '1']);
            }
        }
    }
}
