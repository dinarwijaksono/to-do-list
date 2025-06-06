<?php

namespace Tests\Feature\Livewire\ToDo;

use App\Livewire\Component\AlertSuccess;
use App\Livewire\ToDo\ListTodo;
use App\Livewire\ToDo\ModalCreateTodo;
use App\Livewire\TodoItem\ModalCreateTodoItem;
use App\Models\ToDo;
use App\Models\ToDoItem;
use App\Models\User;
use Database\Seeders\CreateTodoItemSeeder;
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

    public function test_open_modal_create_todo_item()
    {
        $this->seed(CreateTodoSeeder::class);
        $todo = ToDo::first();

        Livewire::test(ListTodo::class)
            ->call('openModalCreateTodoItem', $todo->code)
            ->assertDispatchedTo(ModalCreateTodoItem::class, 'do-open');
    }

    public function test_checked_togle_item_success()
    {
        $this->seed(CreateTodoSeeder::class);
        $this->seed(CreateTodoItemSeeder::class);
        $item = ToDoItem::first();

        Livewire::test(ListTodo::class)
            ->call('checkTogle', $item->id)
            ->assertDispatched('refresh');

        $this->assertDatabaseHas('to_do_items', [
            'id' => $item->id,
            'checked' => true
        ]);

        Livewire::test(ListTodo::class)
            ->call('checkTogle', $item->id)
            ->assertDispatched('refresh');

        $this->assertDatabaseHas('to_do_items', [
            'id' => $item->id,
            'checked' => false
        ]);
    }

    public function test_delete_todo_success()
    {
        $this->seed(CreateTodoSeeder::class);
        $todo = ToDo::first();

        $this->assertDatabaseHas('to_dos', [
            'user_id' => $this->user->id,
            'code' => $todo->code
        ]);

        Livewire::test(ListTodo::class)
            ->call('deleteTodo', $todo->code)
            ->assertDispatchedTo(AlertSuccess::class, 'do-open', 'Todo berhasil dihapus.')
            ->assertDispatched('refresh');

        $this->assertDatabaseMissing('to_dos', [
            'code' => $todo->code,
            'user_id' => $this->user->id
        ]);
    }

    public function test_delete_todo_item_success()
    {
        $this->seed(CreateTodoSeeder::class);
        $this->seed(CreateTodoItemSeeder::class);
        $item = ToDoItem::first();

        $this->assertDatabaseHas('to_do_items', [
            'id' => $item->id
        ]);

        Livewire::test(ListTodo::class)
            ->call('deleteTodoItem', $item->id)
            ->assertDispatchedTo(AlertSuccess::class, 'do-open', 'Todo item berhasil dihapus.')
            ->assertDispatched('refresh');

        $this->assertDatabaseMissing('to_do_items', [
            'id' => $item->id
        ]);
    }
}
