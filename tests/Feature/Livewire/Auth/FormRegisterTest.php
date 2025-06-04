<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\FormRegister;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class FormRegisterTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(FormRegister::class)
            ->assertStatus(200);
    }

    public function test_validate()
    {
        Livewire::test(FormRegister::class)
            ->set('name', '')
            ->set('email', '')
            ->set('password', '')
            ->set('confirmPassword', '')
            ->call('save')
            ->assertHasErrors(['name', 'email', 'password', 'confirmPassword']);

        Livewire::test(FormRegister::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', '1234')
            ->set('confirmPassword', '234d')
            ->call('save')
            ->assertHasErrors(['confirmPassword']);
    }

    public function test_register_success()
    {
        Livewire::test(FormRegister::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->set('confirmPassword', 'test1234')
            ->call('save');

        $this->assertDatabaseHas('users', [
            'name' => 'test',
            'email' => 'test@gmail.com'
        ]);
    }

    public function test_register_failed_email_duplicate()
    {
        Livewire::test(FormRegister::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->set('confirmPassword', 'test1234')
            ->call('save');

        Livewire::test(FormRegister::class)
            ->set('name', 'test')
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->set('confirmPassword', 'test1234')
            ->call('save')
            ->assertHasErrors(['email']);
    }
}
