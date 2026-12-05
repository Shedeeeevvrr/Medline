<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            ['fullname' => 'Смирнова Анна Сергеевна', 'specialization' => 'Терапевт'],
            ['fullname' => 'Кузнецов Дмитрий Олегович', 'specialization' => 'Стоматолог'],
            ['fullname' => 'Попова Елена Викторовна', 'specialization' => 'Дерматолог'],
            ['fullname' => 'Соколов Михаил Андреевич', 'specialization' => 'Невролог'],
        ];
        foreach ($doctors as $doctor) {
            Doctor::firstOrCreate($doctor);
            }
    }
}
