<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::create([
            'title' => 'Тест 1',
            'description' => 'описание тест 1',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Тест 2',
            'description' => 'описание тест 2',
            'status' => 'in_progress',
        ]);

        Task::create([
            'title' => 'Тест 3',
            'description' => 'Описание тест 3',
            'status' => 'done',
        ]);
    }
}
