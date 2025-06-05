<?php

namespace Tests\Feature\Livewire\Auth;

use App\Livewire\Auth\FormLogin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class FormLoginTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(FormLogin::class)
            ->assertStatus(200);
    }

    public function test_validate()
    {
        Livewire::test(FormLogin::class)
            ->set('email', '')
            ->set('password', '')
            ->call('login')
            ->assertHasErrors(['email', 'password']);
    }

    public function test_login_failed_email_is_empty()
    {
        Livewire::test(FormLogin::class)
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->call('login')
            ->assertHasNoErrors(['general' => 'Email atau password salah.']);
    }

    public function test_login_failed_password_is_wrong()
    {
        User::create([
            'name' => 'test',
            'email' => 'test@gmail.com',
            'password' => Hash::make('test1234'),
        ]);

        Livewire::test(FormLogin::class)
            ->set('email', 'test@gmail.com')
            ->set('password', 'password_is_wrong')
            ->call('login')
            ->assertHasNoErrors(['general' => 'Email atau password salah.']);
    }

    public function test_login_success()
    {
        User::create([
            'name' => 'test',
            'email' => 'test@gmail.com',
            'password' => Hash::make('test1234'),
        ]);

        Livewire::test(FormLogin::class)
            ->set('email', 'test@gmail.com')
            ->set('password', 'test1234')
            ->call('login')
            ->assertRedirect('/');
    }
}
