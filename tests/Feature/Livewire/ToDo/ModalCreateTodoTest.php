<?php

namespace Tests\Feature\Livewire\ToDo;

use App\Livewire\Component\AlertSuccess;
use App\Livewire\ToDo\ListTodo;
use App\Livewire\ToDo\ModalCreateTodo;
use App\Models\User;
use Database\Seeders\CreateUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ModalCreateTodoTest extends TestCase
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
        Livewire::test(ModalCreateTodo::class)
            ->assertStatus(200);
    }

    public function test_create_to_do_failed_validate_error()
    {
        Livewire::test(ModalCreateTodo::class)
            ->set('name', '')
            ->call('createTodo')
            ->assertHasErrors('name');
    }

    public function test_create_to_do_success()
    {
        Livewire::test(ModalCreateTodo::class)
            ->set('name', 'contoh to do')
            ->call('createTodo')
            ->assertDispatchedTo(ListTodo::class, 'refresh')
            ->assertDispatchedTo(AlertSuccess::class, 'do-open', 'Todo berhasil di buat.');

        $this->assertDatabaseHas('to_dos', [
            'user_id' => $this->user->id,
            'name' => 'contoh to do'
        ]);
    }
}
