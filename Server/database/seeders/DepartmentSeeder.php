<?php

namespace Database\Seeders;

use App\Models\Departments; // Adicione esta linha
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'TI',
            'Atendimento ao Cliente',
            'RH',
            'Marketing',
            'Financeiro',
            'Vendas',
        ];

        foreach ($departments as $name) {
            Departments::firstOrCreate(['name' => $name], ['status' => 'active']);
        }
    }
}
