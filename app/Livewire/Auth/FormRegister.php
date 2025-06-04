<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class FormRegister extends Component
{
    public $name;
    public $email;
    public $password;
    public $confirmPassword;

    public function getRules()
    {
        return [
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required',
            'confirmPassword' => 'required|same:password'
        ];
    }

    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->confirmPassword = '';

        session()->flash('registerSuccess', 'Akun berhasil di daftarkan.');
    }

    public function render()
    {
        return view('livewire.auth.form-register');
    }
}
