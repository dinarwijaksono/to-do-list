<?php

namespace Tests\Feature\Livewire\Component;

use App\Livewire\Component\Navbar;
use App\Models\User;
use Database\Seeders\CreateUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    public $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateUserSeeder::class);
        $this->user = User::first();
    }

    public function test_renders_successfully()
    {
        $this->actingAs($this->user);

        Livewire::test(Navbar::class)
            ->assertStatus(200);

        $this->assertEquals($this->user->email, auth()->user()->email);
    }

    public function test_logout_success()
    {
        $this->actingAs($this->user);

        Livewire::test(Navbar::class)
            ->call('logout')
            ->assertRedirect('/login');

        $this->assertNull(auth()->user());
    }
}
