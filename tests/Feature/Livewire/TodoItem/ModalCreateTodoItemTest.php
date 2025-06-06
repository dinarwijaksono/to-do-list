<?php

namespace Tests\Feature\Livewire\ToDo;

use App\Livewire\Component\AlertSuccess;
use App\Livewire\ToDo\ListTodo;
use App\Livewire\ToDo\ModalCreateTodo;
use App\Livewire\TodoItem\ModalCreateTodoItem;
use App\Models\ToDo;
use App\Models\User;
use Database\Seeders\CreateTodoSeeder;
use Database\Seeders\CreateUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ModalCreateTodoItemTest extends TestCase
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
        Livewire::test(ModalCreateTodoItem::class)
            ->assertStatus(200);
    }

    public function test_create_to_do_failed_validate_error()
    {
        Livewire::test(ModalCreateTodoItem::class)
            ->set('description', '')
            ->call('createTodoItem')
            ->assertHasErrors('description');
    }

    public function test_create_to_do_success()
    {
        $this->seed(CreateTodoSeeder::class);
        $todo = ToDo::first();

        Livewire::test(ModalCreateTodoItem::class)
            ->set('description', 'contoh to do item')
            ->set('code', $todo->code)
            ->call('createTodoItem')
            ->assertDispatchedTo(ListTodo::class, 'refresh')
            ->assertDispatchedTo(AlertSuccess::class, 'do-open', 'Todo item berhasil di buat.');

        $this->assertDatabaseHas('to_do_items', [
            'description' => 'contoh to do item',
            'to_do_id' => $todo->id,
            'checked' => false
        ]);
    }
}
