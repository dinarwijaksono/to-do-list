<?php

namespace Tests\Feature\Livewire\ToDo;

use App\Livewire\ToDo\ListTodo;
use App\Livewire\ToDo\ModalCreateTodo;
use App\Models\User;
use Database\Seeders\CreateTodoSeeder;
use Database\Seeders\CreateUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ListTodoTest extends TestCase
{
    public $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateUserSeeder::class);
        $this->user = User::first();

        $this->actingAs($this->user);
    }

    public function test_renders_successfully()
    {
        Livewire::test(ListTodo::class)
            ->assertStatus(200);
    }

    public function test_renders_when_to_do_not_empty()
    {
        $this->seed(CreateTodoSeeder::class);
        $this->seed(CreateTodoSeeder::class);
        $this->seed(CreateTodoSeeder::class);

        Livewire::test(ListTodo::class)
            ->assertStatus(200);
    }

    public function test_open_modal_create_todo()
    {
        Livewire::test(ListTodo::class)
            ->call('openModalCreateTodo')
            ->assertDispatchedTo(ModalCreateTodo::class, 'do-open');
    }
}
