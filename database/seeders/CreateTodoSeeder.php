<?php

namespace Database\Seeders;

use App\Models\ToDo;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateTodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        ToDo::create([
            'user_id' => $user->id,
            'code' => \Illuminate\Support\Str::random(10),
            'name' => 'test ' . mt_rand(1, 1000)
        ]);
    }
}
