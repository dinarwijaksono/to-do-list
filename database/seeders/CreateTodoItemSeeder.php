<?php

namespace Database\Seeders;

use App\Models\ToDo;
use App\Models\ToDoItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateTodoItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $todo = ToDo::first();

        ToDoItem::create([
            'to_do_id' => $todo->id,
            'description' => 'contoh description id ' . mt_rand(1, 999)
        ]);
    }
}
