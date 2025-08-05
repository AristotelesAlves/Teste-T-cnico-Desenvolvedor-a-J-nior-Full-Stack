<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Items; // Agora com "s"
use App\Models\Departments; // Agora com "s"
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $departments = ['Atendimento ao Cliente', 'Financeiro', 'TI', 'Marketing', 'Recursos Humanos'];

        // Definindo alguns dados fictícios de itens
        $items = [
            ['name' => 'Computador', 'description' => 'Computador desktop para uso geral'],
            ['name' => 'Cadeira de Escritório', 'description' => 'Cadeira ergonômica para escritório'],
            ['name' => 'Notebook', 'description' => 'Notebook para tarefas diversas'],
            ['name' => 'Monitor', 'description' => 'Monitor LED 24 polegadas'],
            ['name' => 'Teclado', 'description' => 'Teclado mecânico com retroiluminação'],
        ];

        foreach ($departments as $deptName) {
            $department = Departments::where('name', $deptName)->first();

            if ($department) {
                foreach ($items as $itemData) {
                    Items::firstOrCreate(
                        ['department_id' => $department->id, 'name' => $itemData['name']],
                        [
                            'description' => $itemData['description'],
                            'quantity' => rand(1, 10),
                            'status' => 'active'
                        ]
                    );
                }
            }
        }
    }
}
